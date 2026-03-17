<?php

// ════════════════════════════════════════════════════════════════════════════
//  app/Http/Controllers/Web/DossierMedicalWebController.php
//
//  Fusion complète — toutes corrections appliquées :
//
//  ► Méthodes absorbées depuis DossierWebController (supprimé) :
//      • index()        → GET /pro/dossiers-medicaux       (dossiers-medicaux.index)
//      • historique()   → GET /dossiers-historique         (dossiers.historique)
//      • create()       → GET /dossiers-medicaux/create    (dossiers-medicaux.create)
//      • medical()      → GET /medical-dossier/{id}        (dossier.medical)
//      • detail()       → GET /dossier/{id}                (dossier.detail)
//      • downloadPdf()  → GET /dossier/{id}/pdf            (dossier.pdf)
//
//  ► Méthodes déjà présentes :
//      • edit(), show(), showPatient()
//      • updateAntecedents(), addAntecedentItem(), removeAntecedentItem()
//      • updateExamenClinique()
//      • updateInfosUrgence(), updateExamensComplementaires()
//      • updateTraitements(), updateDiagnostic()
//      • updateEvolutionSuivi(), addNote(), removeNote()
//      • addCourbe(), removeCourbe(), addConsultation(), removeConsultation()
//      • updateCRH(), updateCRO()
//      • finaliser()
// ════════════════════════════════════════════════════════════════════════════

namespace App\Http\Controllers\Web;

use App\Enums\RoleUser;
use App\Http\Controllers\Controller;
use App\Models\DossierMedical;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DossierMedicalWebController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  VUES — liste / navigation  (absorbées depuis DossierWebController)
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Liste paginée des dossiers du PRO_SANTE connecté.
     * Route : GET /pro/dossiers-medicaux  →  dossiers-medicaux.index
     *
     * Utilisé par TourneeWebController::createMedicalDossier() (redirect_url)
     * et par le lien "Mes fiches" du PatientDashboard → mesFiches().
     */
    public function index(): View
    {
        $user     = Auth::user();
        $proSante = $user->proSante;

        $dossiers = DossierMedical::with(['patient.user'])
            ->where('pro_sante_id', $proSante->id)
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('pro.dossiers-medicaux.index', compact('dossiers', 'proSante'));
    }

    /**
     * Formulaire de création d'un nouveau dossier médical.
     * Route : GET /dossiers-medicaux/create  →  dossiers-medicaux.create
     *
     * Si ?patient_id=X est fourni (depuis TourneeWebController::createMedicalDossier),
     * redirige directement vers l'édition.
     * Sinon, affiche la liste des patients pour choisir celui pour lequel créer un dossier.
     */
    public function create(Request $request)
    {
        // Si un patient_id est fourni, on redirige directement vers l'édition
        if ($request->filled('patient_id')) {
            return redirect()->route('pro.dossier.edit', ['patientId' => $request->patient_id]);
        }

        $user = Auth::user();

        // Vérifier que l'utilisateur est bien un professionnel de santé
        if (!$user->proSante) {
            abort(403, 'Votre compte n\'est pas associé à un professionnel de santé.');
        }

        $proSante = $user->proSante;

        // Récupérer les patients ayant eu au moins un rendez-vous avec ce professionnel
        $patients = Patient::with('user')
            ->whereHas('rendezVous', fn($q) => $q->where('pro_sante_id', $proSante->id))
            ->orderBy('id')
            ->get();

        // Vue de sélection du patient
        return view('pro.dossier-medical.select-patient', compact('patients', 'proSante'));
    }

    /**
     * Vue dossier médical complet (tous les onglets Angular) en lecture seule.
     * Route : GET /medical-dossier/{id}  →  dossier.medical
     *
     * Délègue à show() pour utiliser la même vue de détail.
     */
    public function medical(int $id): View
    {
        return $this->show($id);
    }

    /**
     * Détail condensé — vue de consultation depuis l'historique.
     * Route : GET /dossier/{id}  →  dossier.detail
     * ⚠ Doit rester AVANT le prefix group /dossier/{dossierId} dans web.php.
     */
    public function detail(int $id): View
    {
        $dossier = DossierMedical::with(['patient.user', 'proSante.user'])->findOrFail($id);
        $this->autoriserAcces($dossier);

        return view('pro.dossier-medical.detail-simple', [
            'dossier'  => $dossier,
            'patient'  => $dossier->patient,
            'proSante' => $dossier->proSante,
        ]);
    }

    /**
     * Téléchargement PDF d'un dossier.
     * Route PRO : GET /dossier/{id}/pdf   →  dossier.pdf
     * Route PAT : GET /dossier/{id}/pdf   →  patient.dossier.pdf
     *
     * Délègue à PDFGeneratorService (cf. Api/DossierMedicalController::generateFiche).
     * Retourne une JsonResponse 501 si le service n'est pas encore implémenté.
     */
    public function downloadPdf(int $id)
    {
        $dossier = DossierMedical::with(['patient.user', 'proSante.user'])->findOrFail($id);
        $this->autoriserAcces($dossier);

        try {
            /** @var \App\Services\PDFGeneratorService $pdfService */
            $pdfService = app(\App\Services\PDFGeneratorService::class);
            $pdfPath    = $pdfService->generateFicheMedicalePDF($dossier);

            return response()->download(
                $pdfPath,
                'dossier-medical-' . $dossier->id . '.pdf',
                ['Content-Type' => 'application/pdf']
            );
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Génération PDF non disponible : ' . $e->getMessage(),
            ], 501);
        }
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  VUES — édition / consultation
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Page principale d'édition — professionnel de santé.
     * Route : GET /pro/patients/{patientId}/dossier/edit  →  pro.dossier.edit
     */
// app/Http/Controllers/Web/DossierMedicalWebController.php

public function edit(int $patientId): View
{
    $patient  = Patient::with('user')->findOrFail($patientId);
    $proSante = Auth::user()->proSante;

    $dossier = DossierMedical::firstOrCreate(
        ['patient_id' => $patientId, 'pro_sante_id' => $proSante->id],
        ['date' => now()]
    );
    $dossier->load(['patient.user', 'proSante.user']);

    // Calcul des onglets remplis pour les indicateurs visuels
    $filledTabs = [
        'infosUrgence'    => !empty($dossier->personne_urgence),
        'antecedents'     => !empty($dossier->antecedents),
        'examenClinique'  => !empty($dossier->examen_clinique),
        'examensCompl'    => !empty($dossier->examens_complementaires),
        'traitements'     => !empty($dossier->traitements),
        'diagnostic'      => !empty($dossier->diagnostic_medical),
        'evolutionSuivi'  => !empty($dossier->evolution_suivi),
        'correspondances' => !empty($dossier->correspondances),
    ];

    // Liste des onglets (réutilisée dans les vues)
    $tabsList = [
        ['id' => 'infos-urgence',          'label' => 'Infos urgence',          'field' => 'infosUrgence',   'icon' => 'bi-person-exclamation',   'iconClass' => 'dm-tab-icon-infos'],
        ['id' => 'antecedents',             'label' => 'Antécédents',             'field' => 'antecedents',    'icon' => 'bi-clipboard-heart',      'iconClass' => 'dm-tab-icon-antecedents'],
        ['id' => 'examen-clinique',         'label' => 'Examen clinique',         'field' => 'examenClinique', 'icon' => 'bi-heart-pulse',          'iconClass' => 'dm-tab-icon-examen'],
        ['id' => 'examens-complementaires', 'label' => 'Examens complémentaires', 'field' => 'examensCompl',   'icon' => 'bi-clipboard2-pulse',     'iconClass' => 'dm-tab-icon-examens-compl'],
        ['id' => 'traitements',             'label' => 'Traitements',             'field' => 'traitements',    'icon' => 'bi-capsule',              'iconClass' => 'dm-tab-icon-traitements'],
        ['id' => 'diagnostic',              'label' => 'Diagnostic',              'field' => 'diagnostic',     'icon' => 'bi-virus',                'iconClass' => 'dm-tab-icon-diagnostic'],
        ['id' => 'evolution-suivi',         'label' => 'Évolution & Suivi',       'field' => 'evolutionSuivi', 'icon' => 'bi-graph-up',             'iconClass' => 'dm-tab-icon-evolution'],
        ['id' => 'correspondances',         'label' => 'Correspondances',         'field' => 'correspondances','icon' => 'bi-envelope-paper',       'iconClass' => 'dm-tab-icon-correspondances'],
    ];

    return view('dossier.medical', [
        'dossier'                => $dossier,
        'patient'                => $patient,
        'proSante'               => $proSante,
        'filledTabs'             => $filledTabs,
        'tabsList'               => $tabsList,

        'antecedentsFields'      => $this->antecedentsFields(),
        'antecedents'            => (array) ($dossier->antecedents ?? []),

        'signesVitaux'           => $this->signesVitaux(),
        'examenClinique'         => (array) ($dossier->examen_clinique ?? []),

        'evolutionSuivi'         => (array) ($dossier->evolution_suivi  ?? []),
        'correspondances'        => (array) ($dossier->correspondances   ?? []),

        'diagnosticMedical'      => (array) ($dossier->diagnostic_medical      ?? []),
        'examensComplementaires' => (array) ($dossier->examens_complementaires ?? []),
        'traitements'            => (array) ($dossier->traitements             ?? []),

        'countryCallingCodes'    => $this->getCountryCallingCodes(),
        'specialites'            => $this->specialites(),
    ]);
}

    /**
     * Détail lecture seule avec onglets (PRO_SANTE + PATIENT).
     * Route : GET /pro/dossiers/{id}  →  pro.dossier.show
     */
    public function show(int $id): View
    {
        $dossier = DossierMedical::with(['patient.user', 'proSante.user'])->findOrFail($id);
        $this->autoriserAcces($dossier);

        return view('pro.dossier-medical.detail', [
            'dossier'   => $dossier,
            'patient'   => $dossier->patient,
            'proSante'  => $dossier->proSante,
            'activeTab' => request('tab', 'infos'),
        ]);
    }

    /**
     * Vue consultation patient — son propre dossier.
     * Route : GET /patient/dossier  →  patient.dossier.show
     */
    public function showPatient(): View
    {
        $patient = Auth::user()->patient;
        $dossier = DossierMedical::where('patient_id', $patient->id)
            ->latest()
            ->firstOrFail();

        return view('patient.dossier-medical.show', compact('dossier', 'patient'));
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  ANTÉCÉDENTS  ←→  AntecedentsComponent
    // ═════════════════════════════════════════════════════════════════════════

    public function updateAntecedents(Request $request, int $dossierId): JsonResponse
    {
        $data = $request->validate([
            'antecedentsMedicaux'         => ['nullable', 'array', 'max:10'],
            'antecedentsMedicaux.*'       => ['string', 'max:100'],
            'antecedentsChirurgicaux'     => ['nullable', 'array', 'max:10'],
            'antecedentsChirurgicaux.*'   => ['string', 'max:100'],
            'antecedentsObstetricaux'     => ['nullable', 'array', 'max:10'],
            'antecedentsObstetricaux.*'   => ['string', 'max:100'],
            'antecedentsPsychologiques'   => ['nullable', 'array', 'max:10'],
            'antecedentsPsychologiques.*' => ['string', 'max:100'],
            'maladiesFamiliales'          => ['nullable', 'array', 'max:10'],
            'maladiesFamiliales.*'        => ['string', 'max:100'],
            'allergies'                   => ['nullable', 'array', 'max:10'],
            'allergies.*'                 => ['string', 'max:100'],
        ]);

        $dossier              = DossierMedical::findOrFail($dossierId);
        $dossier->antecedents = array_merge((array) ($dossier->antecedents ?? []), $data);
        $dossier->save();

        return response()->json(['success' => true, 'message' => 'Antécédents mis à jour.', 'data' => $dossier->antecedents]);
    }

    public function addAntecedentItem(Request $request, int $dossierId): JsonResponse
    {
        $request->validate([
            'field' => ['required', 'in:antecedentsMedicaux,antecedentsChirurgicaux,antecedentsObstetricaux,antecedentsPsychologiques,maladiesFamiliales,allergies'],
            'value' => ['required', 'string', 'max:100'],
        ]);

        $dossier = DossierMedical::findOrFail($dossierId);
        $field   = $request->field;
        $current = (array) (data_get($dossier->antecedents, $field) ?? []);

        if (count($current) >= 10) {
            return response()->json(['success' => false, 'message' => 'Limite de 10 éléments atteinte.'], 422);
        }

        $value = trim($request->value);
        if (in_array(mb_strtolower($value), array_map('mb_strtolower', $current))) {
            return response()->json(['success' => false, 'message' => 'Cet élément existe déjà.'], 422);
        }

        $antecedents         = (array) ($dossier->antecedents ?? []);
        $antecedents[$field] = array_values(array_merge($current, [$value]));
        $dossier->antecedents = $antecedents;
        $dossier->save();

        return response()->json([
            'success'   => true,
            'data'      => $antecedents[$field],
            'count'     => count($antecedents[$field]),
            'remaining' => 10 - count($antecedents[$field]),
        ]);
    }

    public function removeAntecedentItem(Request $request, int $dossierId): JsonResponse
    {
        $request->validate([
            'field' => ['required', 'in:antecedentsMedicaux,antecedentsChirurgicaux,antecedentsObstetricaux,antecedentsPsychologiques,maladiesFamiliales,allergies'],
            'value' => ['required', 'string'],
        ]);

        $dossier             = DossierMedical::findOrFail($dossierId);
        $field               = $request->field;
        $current             = (array) (data_get($dossier->antecedents, $field) ?? []);
        $antecedents         = (array) ($dossier->antecedents ?? []);
        $antecedents[$field] = array_values(array_filter($current, fn($v) => $v !== $request->value));
        $dossier->antecedents = $antecedents;
        $dossier->save();

        return response()->json(['success' => true, 'data' => $antecedents[$field], 'count' => count($antecedents[$field])]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  EXAMEN CLINIQUE  ←→  ExamenCliniqueFormComponent
    // ═════════════════════════════════════════════════════════════════════════

    public function updateExamenClinique(Request $request, int $dossierId): JsonResponse
    {
        $data = $request->validate([
            'poids'                       => ['nullable', 'numeric', 'between:0,500'],
            'taille'                      => ['nullable', 'numeric', 'between:0,300'],
            'tensionArterielle'           => ['nullable', 'string', 'max:20', 'regex:/^\d{2,3}\/\d{2,3}$/'],
            'temperature'                 => ['nullable', 'numeric', 'between:30,45'],
            'frequenceCardiaque'          => ['nullable', 'integer', 'between:0,300'],
            'saturationOxygene'           => ['nullable', 'integer', 'between:0,100'],
            'frequenceRespiratoire'       => ['nullable', 'integer', 'between:0,60'],
            'glycemie'                    => ['nullable', 'numeric', 'between:0,1000'],
            'bilanPhysique'               => ['nullable', 'array'],
            'bilanPhysique.*.partie'      => ['required_with:bilanPhysique', 'string', 'max:100'],
            'bilanPhysique.*.observation' => ['required_with:bilanPhysique', 'string', 'max:500'],
            'observations'                => ['nullable', 'array'],
            'observations.*'              => ['string', 'max:300'],
        ], [
            'tensionArterielle.regex'   => 'Format attendu : 120/80 mmHg.',
            'temperature.between'       => 'La température doit être entre 30 et 45 °C.',
            'saturationOxygene.between' => 'La saturation doit être entre 0 et 100 %.',
        ]);

        $dossier                  = DossierMedical::findOrFail($dossierId);
        $dossier->examen_clinique = array_merge((array) ($dossier->examen_clinique ?? []), $data);
        $dossier->save();

        $examen = (array) $dossier->examen_clinique;

        return response()->json([
            'success'    => true,
            'message'    => 'Examen clinique mis à jour.',
            'data'       => $examen,
            'imc'        => $this->calcImc($examen),
            'completion' => $this->calcCompletion($examen),
        ]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  INFORMATIONS D'URGENCE
    // ═════════════════════════════════════════════════════════════════════════

    public function updateInfosUrgence(Request $request, int $dossierId): JsonResponse
    {
        $request->validate([
            'couvertureSociale'  => ['required', 'string', 'max:255'],
            'personneUrgence'    => ['required', 'string', 'max:255'],
            'indicatifUrgence'   => ['nullable', 'string', 'max:10'],
            'telPersonneUrgence' => ['required', 'string', 'max:20'],
        ]);

        $dossier = DossierMedical::findOrFail($dossierId);
        $dossier->update([
            'couverture_sociale'   => $request->couvertureSociale,
            'personne_urgence'     => $request->personneUrgence,
            'indicatif_urgence'    => $request->indicatifUrgence,
            'tel_personne_urgence' => $request->telPersonneUrgence,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Informations d'urgence mises à jour.",
            'data'    => $dossier->only(['couverture_sociale', 'personne_urgence', 'indicatif_urgence', 'tel_personne_urgence']),
        ]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  EXAMENS COMPLÉMENTAIRES
    // ═════════════════════════════════════════════════════════════════════════

    public function updateExamensComplementaires(Request $request, int $dossierId): JsonResponse
    {
        $data = $request->validate([
            'analysesSanguines'          => ['nullable', 'array'],
            'analysesSanguines.*.nom'    => ['required_with:analysesSanguines', 'string', 'max:200'],
            'analysesSanguines.*.valeur' => ['nullable', 'string', 'max:100'],
            'analysesUrines'             => ['nullable', 'array'],
            'analysesUrines.*.nom'       => ['required_with:analysesUrines', 'string', 'max:200'],
            'analysesUrines.*.valeur'    => ['nullable', 'string', 'max:100'],
            'radiographies'              => ['nullable', 'array'],
            'radiographies.*'            => ['string', 'max:200'],
            'echographies'               => ['nullable', 'array'],
            'echographies.*'             => ['string', 'max:200'],
            'scanners'                   => ['nullable', 'array'],
            'scanners.*'                 => ['string', 'max:200'],
            'irm'                        => ['nullable', 'array'],
            'irm.*'                      => ['string', 'max:200'],
            'testsSpeciaux'              => ['nullable', 'array'],
            'testsSpeciaux.*.nom'        => ['required_with:testsSpeciaux', 'string', 'max:200'],
            'testsSpeciaux.*.resultat'   => ['nullable', 'string', 'max:500'],
        ]);

        $dossier                          = DossierMedical::findOrFail($dossierId);
        $dossier->examens_complementaires = $data;
        $dossier->save();

        return response()->json(['success' => true, 'message' => 'Examens complémentaires mis à jour.', 'data' => $dossier->examens_complementaires]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  TRAITEMENTS
    // ═════════════════════════════════════════════════════════════════════════

    public function updateTraitements(Request $request, int $dossierId): JsonResponse
    {
        $data = $request->validate([
            'medicaments'                 => ['nullable', 'array'],
            'medicaments.*.nom'           => ['required_with:medicaments', 'string', 'max:200'],
            'medicaments.*.posologie'     => ['nullable', 'string', 'max:200'],
            'medicaments.*.voie'          => ['nullable', 'string', 'max:100'],
            'medicaments.*.duree'         => ['nullable', 'string', 'max:100'],
            'medicaments.*.commentaire'   => ['nullable', 'string', 'max:500'],
            'soins'                       => ['nullable', 'array'],
            'soins.*.type_soin'           => ['required_with:soins', 'string', 'max:200'],
            'soins.*.frequence'           => ['nullable', 'string', 'max:100'],
            'soins.*.commentaire'         => ['nullable', 'string', 'max:500'],
            'interventions'               => ['nullable', 'array'],
            'interventions.*.nom'         => ['required_with:interventions', 'string', 'max:200'],
            'interventions.*.date_prevue' => ['nullable', 'date'],
            'interventions.*.objectif'    => ['nullable', 'string', 'max:500'],
            'interventions.*.commentaire' => ['nullable', 'string', 'max:500'],
        ]);

        $dossier              = DossierMedical::findOrFail($dossierId);
        $dossier->traitements = $data;
        $dossier->save();

        return response()->json(['success' => true, 'message' => 'Traitements mis à jour.', 'data' => $dossier->traitements]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  DIAGNOSTIC MÉDICAL
    // ═════════════════════════════════════════════════════════════════════════

    public function updateDiagnostic(Request $request, int $dossierId): JsonResponse
    {
        $data = $request->validate([
            'diagnosticPrincipal'      => ['required', 'string', 'max:500'],
            'codePrincipal'            => ['nullable', 'string', 'max:50'],
            'systemeCodification'      => ['nullable', 'string', 'in:ICD-10,ICD-11,CIM'],
            'diagnosticsSecondaires'   => ['nullable', 'array'],
            'diagnosticsSecondaires.*' => ['string', 'max:500'],
        ]);

        $dossier                     = DossierMedical::findOrFail($dossierId);
        $dossier->diagnostic_medical = $data;
        $dossier->save();

        return response()->json(['success' => true, 'message' => 'Diagnostic mis à jour.', 'data' => $dossier->diagnostic_medical]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  ÉVOLUTION & SUIVI  ←→  EvolutionSuiviComponent
    // ═════════════════════════════════════════════════════════════════════════

    public function updateEvolutionSuivi(Request $request, int $dossierId): JsonResponse
    {
        $data = $request->validate([
            'notesEvolution'              => ['nullable', 'array', 'max:20'],
            'notesEvolution.*'            => ['string', 'max:500'],
            'courbes'                     => ['nullable', 'array', 'max:5'],
            'courbes.*.type'              => ['required_with:courbes', 'string', 'max:100'],
            'courbes.*.mesures'           => ['required_with:courbes', 'array', 'min:1'],
            'courbes.*.mesures.*.date'    => ['required', 'date'],
            'courbes.*.mesures.*.valeur'  => ['required', 'numeric'],
            'consultations'               => ['nullable', 'array', 'max:10'],
            'consultations.*.medecin_nom' => ['required_with:consultations', 'string', 'max:100'],
            'consultations.*.date'        => ['required_with:consultations', 'date'],
            'consultations.*.resume'      => ['required_with:consultations', 'string', 'max:1000'],
        ]);

        $dossier                  = DossierMedical::findOrFail($dossierId);
        $dossier->evolution_suivi = $data;
        $dossier->save();

        return response()->json(['success' => true, 'message' => 'Évolution & Suivi mis à jour.', 'data' => $dossier->evolution_suivi]);
    }

    public function addNote(Request $request, int $dossierId): JsonResponse
    {
        $request->validate(['note' => ['required', 'string', 'max:500']]);

        $dossier = DossierMedical::findOrFail($dossierId);
        $evo     = (array) ($dossier->evolution_suivi ?? []);
        $notes   = $evo['notesEvolution'] ?? [];

        if (count($notes) >= 20) {
            return response()->json(['success' => false, 'message' => 'Limite de 20 notes atteinte.'], 422);
        }

        $notes[]               = trim($request->note);
        $evo['notesEvolution'] = $notes;
        $dossier->evolution_suivi = $evo;
        $dossier->save();

        return response()->json(['success' => true, 'data' => $notes, 'count' => count($notes), 'remaining' => 20 - count($notes)]);
    }

    public function removeNote(Request $request, int $dossierId): JsonResponse
    {
        $request->validate(['index' => ['required', 'integer', 'min:0']]);

        $dossier = DossierMedical::findOrFail($dossierId);
        $evo     = (array) ($dossier->evolution_suivi ?? []);
        $notes   = $evo['notesEvolution'] ?? [];
        array_splice($notes, $request->index, 1);
        $evo['notesEvolution']    = array_values($notes);
        $dossier->evolution_suivi = $evo;
        $dossier->save();

        return response()->json(['success' => true, 'data' => $evo['notesEvolution']]);
    }

    public function addCourbe(Request $request, int $dossierId): JsonResponse
    {
        $request->validate([
            'type'             => ['required', 'string', 'max:100'],
            'mesures'          => ['required', 'array', 'min:1'],
            'mesures.*.date'   => ['required', 'date'],
            'mesures.*.valeur' => ['required', 'numeric'],
        ]);

        $dossier = DossierMedical::findOrFail($dossierId);
        $evo     = (array) ($dossier->evolution_suivi ?? []);
        $courbes = $evo['courbes'] ?? [];

        if (count($courbes) >= 5) {
            return response()->json(['success' => false, 'message' => 'Limite de 5 courbes atteinte.'], 422);
        }

        $courbes[]                = $request->only(['type', 'mesures']);
        $evo['courbes']           = $courbes;
        $dossier->evolution_suivi = $evo;
        $dossier->save();

        return response()->json(['success' => true, 'data' => $courbes, 'count' => count($courbes)]);
    }

    public function removeCourbe(Request $request, int $dossierId): JsonResponse
    {
        $request->validate(['index' => ['required', 'integer', 'min:0']]);

        $dossier = DossierMedical::findOrFail($dossierId);
        $evo     = (array) ($dossier->evolution_suivi ?? []);
        $courbes = $evo['courbes'] ?? [];
        array_splice($courbes, $request->index, 1);
        $evo['courbes']           = array_values($courbes);
        $dossier->evolution_suivi = $evo;
        $dossier->save();

        return response()->json(['success' => true, 'data' => $evo['courbes']]);
    }

    public function addConsultation(Request $request, int $dossierId): JsonResponse
    {
        $request->validate([
            'medecin_nom' => ['required', 'string', 'max:100'],
            'date'        => ['required', 'date'],
            'resume'      => ['required', 'string', 'max:1000'],
        ]);

        $dossier       = DossierMedical::findOrFail($dossierId);
        $evo           = (array) ($dossier->evolution_suivi ?? []);
        $consultations = $evo['consultations'] ?? [];

        if (count($consultations) >= 10) {
            return response()->json(['success' => false, 'message' => 'Limite de 10 consultations atteinte.'], 422);
        }

        $consultations[] = [
            'medecin'     => ['nom' => $request->medecin_nom],
            'medecin_nom' => $request->medecin_nom,
            'date'        => $request->date,
            'resume'      => $request->resume,
        ];
        $evo['consultations']     = $consultations;
        $dossier->evolution_suivi = $evo;
        $dossier->save();

        return response()->json(['success' => true, 'data' => $consultations, 'count' => count($consultations)]);
    }

    public function removeConsultation(Request $request, int $dossierId): JsonResponse
    {
        $request->validate(['index' => ['required', 'integer', 'min:0']]);

        $dossier       = DossierMedical::findOrFail($dossierId);
        $evo           = (array) ($dossier->evolution_suivi ?? []);
        $consultations = $evo['consultations'] ?? [];
        array_splice($consultations, $request->index, 1);
        $evo['consultations']     = array_values($consultations);
        $dossier->evolution_suivi = $evo;
        $dossier->save();

        return response()->json(['success' => true, 'data' => $evo['consultations']]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  CORRESPONDANCES  ←→  CorrespondancesComponent
    // ═════════════════════════════════════════════════════════════════════════

    public function updateCRH(Request $request, int $dossierId): JsonResponse
    {
        $data = $request->validate([
            'dateAdmission'           => ['nullable', 'date'],
            'dateSortie'              => ['nullable', 'date', 'after_or_equal:dateAdmission'],
            'diagnosticAdmission'     => ['nullable', 'array'],
            'diagnosticAdmission.*'   => ['string', 'max:200'],
            'diagnosticSortie'        => ['nullable', 'array'],
            'diagnosticSortie.*'      => ['string', 'max:200'],
            'recommandationsSortie'   => ['nullable', 'array', 'max:10'],
            'recommandationsSortie.*' => ['string', 'max:300'],
        ], [
            'dateSortie.after_or_equal' => "La date de sortie doit être postérieure à la date d'admission.",
            'recommandationsSortie.max' => 'Maximum 10 recommandations.',
        ]);

        $dossier = DossierMedical::findOrFail($dossierId);
        $corr    = (array) ($dossier->correspondances ?? []);
        $corr['compteRenduHospitalisation'] = $data;
        $dossier->correspondances           = $corr;
        $dossier->save();

        return response()->json(['success' => true, 'message' => 'CRH enregistré.', 'data' => $corr]);
    }

    public function updateCRO(Request $request, int $dossierId): JsonResponse
    {
        $data = $request->validate([
            'nomIntervention'      => ['nullable', 'string', 'max:255'],
            'indicationOperatoire' => ['nullable', 'string', 'max:2000'],
            'descriptionActe'      => ['nullable', 'string', 'max:5000'],
            'conclusion'           => ['nullable', 'string', 'max:2000'],
            'complications'        => ['nullable', 'array', 'max:10'],
            'complications.*'      => ['string', 'max:300'],
        ], [
            'complications.max' => 'Maximum 10 complications.',
        ]);

        $dossier = DossierMedical::findOrFail($dossierId);
        $corr    = (array) ($dossier->correspondances ?? []);
        $corr['compteRenduOperatoire'] = $data;
        $dossier->correspondances      = $corr;
        $dossier->save();

        return response()->json(['success' => true, 'message' => 'CRO enregistré.', 'data' => $corr]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  FINALISATION
    // ═════════════════════════════════════════════════════════════════════════

    /** POST /dossier/{id}/finaliser */
    public function finaliser(int $dossierId): JsonResponse
    {
        $dossier         = DossierMedical::findOrFail($dossierId);
        $dossier->resume = $this->genererResume($dossier);
        $dossier->save();

        return response()->json([
            'success'  => true,
            'message'  => 'Dossier finalisé.',
            'redirect' => route('tournee'), // → GET /tournee-optimisee
        ]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  HELPERS PRIVÉS
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Contrôle d'accès partagé : PRO_SANTE référent OU PATIENT concerné.
     * Abort 403 si non autorisé.
     */
    private function autoriserAcces(DossierMedical $dossier): void
    {
        $user = Auth::user();

        $ok = ($user->proSante && $user->proSante->id === $dossier->pro_sante_id)
           || ($user->patient && $user->patient->id === $dossier->patient_id);

        if (!$ok) {
            abort(403, 'Accès non autorisé à ce dossier médical.');
        }
    }

    private function calcImc(array $examen): ?float
    {
        if (!empty($examen['poids']) && !empty($examen['taille']) && $examen['taille'] > 0) {
            $t = $examen['taille'] / 100;
            return round($examen['poids'] / ($t * $t), 1);
        }
        return null;
    }

    private function calcCompletion(array $examen): int
    {
        $fields = ['poids', 'taille', 'tensionArterielle', 'temperature', 'frequenceCardiaque', 'saturationOxygene', 'frequenceRespiratoire', 'glycemie'];
        $filled = count(array_filter(array_map(fn($f) => $examen[$f] ?? null, $fields)));
        $extra  = (int) (!empty($examen['bilanPhysique'])) + (int) (!empty($examen['observations']));
        return (int) round(($filled + $extra) / (count($fields) + 2) * 100);
    }

    private function genererResume(DossierMedical $dossier): string
    {
        $resume  = "Dossier médical du " . $dossier->date->format('d/m/Y') . "\n";
        $resume .= "Patient : " . $dossier->patient->user->prenom . " " . $dossier->patient->user->nom . "\n";
        $resume .= "Professionnel : " . $dossier->proSante->user->prenom . " " . $dossier->proSante->user->nom . "\n\n";

        if ($diag = $dossier->diagnostic_medical) {
            $resume .= "Diagnostic principal : " . ($diag['diagnosticPrincipal'] ?? 'Non spécifié') . "\n";
        }
        if ($evo = $dossier->evolution_suivi) {
            $notes = $evo['notesEvolution'] ?? [];
            if (count($notes)) {
                $resume .= "Notes d'évolution : " . count($notes) . " note(s)\n";
            }
        }

        return $resume;
    }

    private function antecedentsFields(): array
    {
        return [
            ['name' => 'antecedentsMedicaux',      'label' => 'Antécédents Médicaux',       'description' => 'Maladies, pathologies chroniques',          'icon' => 'bi-heart-pulse',          'iconBg' => 'bg-red-100 text-red-600',       'maxItems' => 10, 'placeholder' => 'Ex: Diabète, Hypertension...'],
            ['name' => 'antecedentsChirurgicaux',   'label' => 'Antécédents Chirurgicaux',   'description' => 'Opérations et interventions',               'icon' => 'bi-scissors',             'iconBg' => 'bg-green-100 text-green-600',   'maxItems' => 10, 'placeholder' => 'Ex: Appendicectomie...'],
            ['name' => 'antecedentsObstetricaux',   'label' => 'Antécédents Obstétricaux',   'description' => 'Grossesses, accouchements',                 'icon' => 'bi-gender-female',        'iconBg' => 'bg-pink-100 text-pink-600',     'maxItems' => 10, 'placeholder' => 'Ex: G2P1, césarienne...'],
            ['name' => 'antecedentsPsychologiques', 'label' => 'Antécédents Psychologiques', 'description' => 'Antécédents psychiatriques et psy',         'icon' => 'bi-brain',                'iconBg' => 'bg-purple-100 text-purple-600', 'maxItems' => 10, 'placeholder' => 'Ex: Dépression, anxiété...'],
            ['name' => 'maladiesFamiliales',         'label' => 'Maladies Familiales',        'description' => 'Antécédents héréditaires connus',           'icon' => 'bi-people',               'iconBg' => 'bg-blue-100 text-blue-600',     'maxItems' => 10, 'placeholder' => 'Ex: Cancer colorectal...'],
            ['name' => 'allergies',                  'label' => 'Allergies',                  'description' => 'Allergies médicamenteuses et alimentaires', 'icon' => 'bi-exclamation-triangle', 'iconBg' => 'bg-yellow-100 text-yellow-600', 'maxItems' => 10, 'placeholder' => 'Ex: Pénicilline, Arachides...'],
        ];
    }

    private function signesVitaux(): array
    {
        return [
            ['label' => 'Poids (kg)',            'name' => 'poids',                 'type' => 'number', 'step' => '0.1', 'icon' => 'bi-speedometer2', 'color' => 'text-blue-500',   'placeholder' => 'Ex: 70'],
            ['label' => 'Taille (cm)',            'name' => 'taille',                'type' => 'number', 'step' => '1',   'icon' => 'bi-rulers',       'color' => 'text-green-500',  'placeholder' => 'Ex: 175'],
            ['label' => 'Tension artérielle',     'name' => 'tensionArterielle',     'type' => 'text',   'step' => null,  'icon' => 'bi-heart-pulse',  'color' => 'text-red-500',    'placeholder' => 'Ex: 120/80'],
            ['label' => 'Température (°C)',       'name' => 'temperature',           'type' => 'number', 'step' => '0.1', 'icon' => 'bi-thermometer',  'color' => 'text-orange-500', 'placeholder' => 'Ex: 37.2'],
            ['label' => 'Fréquence cardiaque',    'name' => 'frequenceCardiaque',    'type' => 'number', 'step' => '1',   'icon' => 'bi-heart',        'color' => 'text-pink-500',   'placeholder' => 'Ex: 72'],
            ['label' => 'Saturation O2 (%)',      'name' => 'saturationOxygene',     'type' => 'number', 'step' => '1',   'icon' => 'bi-lungs',        'color' => 'text-purple-500', 'placeholder' => 'Ex: 98'],
            ['label' => 'Fréquence respiratoire', 'name' => 'frequenceRespiratoire', 'type' => 'number', 'step' => '1',   'icon' => 'bi-wind',         'color' => 'text-teal-500',   'placeholder' => 'Ex: 16'],
            ['label' => 'Glycémie (mg/dL)',       'name' => 'glycemie',              'type' => 'number', 'step' => '1',   'icon' => 'bi-droplet',      'color' => 'text-yellow-500', 'placeholder' => 'Ex: 95'],
        ];
    }

    private function getCountryCallingCodes(): array
    {
        return [
            ['code' => '+221', 'name' => 'Sénégal',      'flag' => '🇸🇳', 'countryCode' => 'SN'],
            ['code' => '+33',  'name' => 'France',        'flag' => '🇫🇷', 'countryCode' => 'FR'],
            ['code' => '+225', 'name' => "Côte d'Ivoire", 'flag' => '🇨🇮', 'countryCode' => 'CI'],
            ['code' => '+229', 'name' => 'Bénin',         'flag' => '🇧🇯', 'countryCode' => 'BJ'],
            ['code' => '+223', 'name' => 'Mali',          'flag' => '🇲🇱', 'countryCode' => 'ML'],
            ['code' => '+224', 'name' => 'Guinée',        'flag' => '🇬🇳', 'countryCode' => 'GN'],
            ['code' => '+227', 'name' => 'Niger',         'flag' => '🇳🇪', 'countryCode' => 'NE'],
            ['code' => '+226', 'name' => 'Burkina Faso',  'flag' => '🇧🇫', 'countryCode' => 'BF'],
            ['code' => '+1',   'name' => 'USA/Canada',    'flag' => '🇺🇸', 'countryCode' => 'US'],
            ['code' => '+44',  'name' => 'Royaume-Uni',   'flag' => '🇬🇧', 'countryCode' => 'GB'],
        ];
    }

    private function specialites(): array
    {
        return [
            'Généraliste', 'Pédiatre', 'Cardiologue', 'Gynécologue', 'Dentiste',
            'Dermatologue', 'Ophtalmologue', 'Orthopédiste', 'ORL', 'Neurologue',
            'Pneumologue', 'Gastro-entérologue', 'Endocrinologue', 'Urologue',
            'Rhumatologue', 'Oncologue', 'Psychiatre', 'Chirurgien',
        ];
    }

    public static function statutClass(string $statut): string
    {
        return match($statut) {
            'VALIDE'    => 'status-valide',
            'REFUSE'    => 'status-annule',
            'EN_COURS'  => 'status-en_attente',
            'BROUILLON' => 'status-en_attente',
            default     => 'status-en_attente',
        };
    }

    public static function statutIcon(string $statut): string
    {
        return match($statut) {
            'VALIDE'    => 'bi-check2-circle',
            'EN_COURS'  => 'bi-clock',
            'BROUILLON' => 'bi-pencil',
            'REFUSE'    => 'bi-x-circle',
            default     => 'bi-question-circle',
        };
    }

    public static function statutLabel(string $statut): string
    {
        return match($statut) {
            'VALIDE'    => 'Validé',
            'EN_COURS'  => 'En cours',
            'BROUILLON' => 'Brouillon',
            'REFUSE'    => 'Refusé',
            default     => 'Inconnu',
        };
    }

    public function historique(Request $request): View
    {
        $user = Auth::user();

        // Cas PATIENT : vue simplifiée
        if ($user->patient) {
            $patient  = $user->patient;
            $dossiers = DossierMedical::with(['proSante.user'])
                ->where('patient_id', $patient->id)
                ->orderByDesc('created_at')
                ->paginate(15);

            return view('patient.dossiers.historique', compact('dossiers', 'patient'));
        }

        // ─── PRO_SANTE ─────────────────────────────────────────────────────────
        $proSante = $user->proSante;

        // Récupération des filtres depuis la requête
        $filters = [
            'nomPatient' => $request->input('nomPatient', ''),
            'date'       => $request->input('date', ''),
            'statut'     => $request->input('statut', ''),
            'patientId'  => $request->input('patientId', ''),
        ];

        // Construction de la requête de base
        $query = DossierMedical::with(['patient.user'])
            ->where('pro_sante_id', $proSante->id);

        // Application des filtres
        if (!empty($filters['nomPatient'])) {
            $query->whereHas('patient.user', function ($q) use ($filters) {
                $q->where('nom', 'like', '%' . $filters['nomPatient'] . '%')
                  ->orWhere('prenom', 'like', '%' . $filters['nomPatient'] . '%');
            });
        }

        if (!empty($filters['date'])) {
            $query->whereDate('created_at', $filters['date']);
        }

        if (!empty($filters['statut'])) {
            $query->where('statut', $filters['statut']);
        }

        if (!empty($filters['patientId'])) {
            $query->where('patient_id', $filters['patientId']);
        }

        // Pagination avec conservation des filtres
        $dossiers = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        // Liste des patients pour le filtre déroulant
        $patients = Patient::whereHas('dossierMedicaux', function ($q) use ($proSante) {
                $q->where('pro_sante_id', $proSante->id);
            })
            ->with('user')
            ->get()
            ->map(fn($p) => [
                'id'     => $p->id,
                'nom'    => $p->user->nom,
                'prenom' => $p->user->prenom,
            ]);

        // Statistiques globales (non filtrées)
        $totalDossiers   = DossierMedical::where('pro_sante_id', $proSante->id)->count();
        $dossiersValides = DossierMedical::where('pro_sante_id', $proSante->id)
            ->where('statut', 'VALIDE')
            ->count();

        $userRole = 'PRO_SANTE';

        // Vue corrigée : correspond au chemin réel du fichier
        return view('pro.dossiers-medicaux.historique', compact(
            'dossiers',
            'proSante',
            'patients',
            'filters',
            'totalDossiers',
            'dossiersValides',
            'userRole'
        ));
    }
}