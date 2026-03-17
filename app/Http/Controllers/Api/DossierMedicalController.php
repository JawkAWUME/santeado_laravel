<?php // app/Http/Controllers/Api/DossierMedicalController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DossierMedical;
use App\Services\DossierMedicalService;
use App\Services\PDFGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class DossierMedicalController extends Controller {
    public function __construct(
        protected DossierMedicalService $service,
        protected PDFGeneratorService $pdfService
    ) {
        $this->middleware('auth:sanctum');
    }
   

    /** GET /dossier/all — Tous les dossiers (réservé aux ProSante/Admin) */
    public function index(Request $request): JsonResponse
    {
        $user = auth()->user();
        $dossiers = DossierMedical::with(['patient.user', 'proSante.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return response()->json(['success' => true, 'data' => $dossiers]);
    }

    /** GET /dossier/mes-dossiers — Dossiers de l'utilisateur connecté */
    public function mesDossiers(): JsonResponse
    {
        $user = auth()->user();
        $query = DossierMedical::with(['patient.user', 'proSante.user']);

        if ($user->role === 'PATIENT') {
            $query->where('patient_id', $user->patient->id);
        } elseif ($user->role === 'PRO_SANTE') {
            $query->where('pro_sante_id', $user->proSante->id);
        }

        return response()->json(['success' => true, 'data' => $query->get()]);
    }

    /** GET /dossier/search?patientId=&filterDate=&patientName= */
    public function search(Request $request): JsonResponse
    {
        $query = DossierMedical::with(['patient.user']);
        if ($request->filled('patientId')) $query->where('patient_id', $request->patientId);
        if ($request->filled('filterDate')) $query->whereDate('created_at', $request->filterDate);
        if ($request->filled('patientName')) {
            $query->whereHas('patient.user', fn($q) => $q->where('nom', 'like', "%".$request->patientName."%"));
        }
        return response()->json(['success' => true, 'data' => $query->paginate(20)]);
    }

    /** GET /dossier/patient/{patientId} */
    public function byPatient(int $patientId): JsonResponse
    {
        $dossiers = DossierMedical::with(['patient.user', 'proSante.user'])
            ->where('patient_id', $patientId)->get();
        return response()->json(['success' => true, 'data' => $dossiers]);
    }

    /** GET /dossier/{id} */
    public function show(int $id): JsonResponse
    {
        $dossier = DossierMedical::with(['patient.user', 'proSante.user', 'historiques', 'documents'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $dossier]);
    }

    /** POST /dossier/creer/{patientId} — Créer un dossier vide pour un patient */
    public function creerPourPatient(int $patientId): JsonResponse
    {
        $dossier = DossierMedical::create([
            'patient_id' => $patientId,
            'date' => now(),
        ]);
        return response()->json(['success' => true, 'data' => $dossier->load('patient.user')], 201);
    }

    /** PUT /dossier/{id}/infos-urgence — Informations d'urgence */
    public function updateInfosUrgence(Request $request, int $id): JsonResponse
    {
        $dossier = DossierMedical::findOrFail($id);
        $dossier->update([
            'couverture_sociale' => $request->couvertureSociale,
            'personne_urgence' => $request->personneUrgence,
            'tel_personne_urgence' => $request->telPersonneUrgence,
        ]);
        return response()->json(['success' => true, 'data' => $dossier]);
    }

    /** PUT /dossier/{id}/examens-complementaires */
    public function updateExamensComplementaires(Request $request, int $id): JsonResponse
    {
        $dossier = DossierMedical::findOrFail($id);
        $dossier->examen_clinique = array_merge($dossier->examen_clinique ?? [], 
            $request->only(['analysesSanguines', 'analysesUrines', 'radiographies', 'echographies', 'irm', 'scanners', 'testsSpeciaux']));
        $dossier->save();
        return response()->json(['success' => true, 'data' => $dossier]);
    }

    /** PUT /dossier/{id}/traitements */
    public function updateTraitements(Request $request, int $id): JsonResponse
    {
        $dossier = DossierMedical::findOrFail($id);
        $dossier->traitements = $request->only(['medicaments', 'soinsParamedicaux', 'interventions']);
        $dossier->save();
        return response()->json(['success' => true, 'data' => $dossier]);
    }

    /** PUT /dossier/{id}/diagnostic */
    public function updateDiagnosticMedical(Request $request, int $id): JsonResponse
    {
        $dossier = DossierMedical::findOrFail($id);
        $dossier->diagnostic_medical = $request->only(['diagnosticPrincipal', 'codePrincipal', 'systemeCodification', 'diagnosticsSecondaires']);
        $dossier->save();
        return response()->json(['success' => true, 'data' => $dossier]);
    }

    /** PUT /dossier/{id}/evolution */
    public function updateEvolutionSuivi(Request $request, int $id): JsonResponse
    {
        $dossier = DossierMedical::findOrFail($id);
        $dossier->evolution_suivi = $request->only(['notesEvolution', 'courbes', 'consultations']);
        $dossier->save();
        return response()->json(['success' => true, 'data' => $dossier]);
    }

    /** PUT /dossier/{id}/correspondances */
    public function updateCorrespondances(Request $request, int $id): JsonResponse
    {
        $dossier = DossierMedical::findOrFail($id);
        $dossier->correspondances = $request->only(['compteRenduHospitalisation', 'compteRenduOperatoire', 'lettreConfrere']);
        $dossier->save();
        return response()->json(['success' => true, 'data' => $dossier]);
    }

    /** GET /dossier/fiche/{id} — Générer et télécharger le PDF (réponse blob) */
    public function generateFiche(int $id): mixed
    {
        $dossier = DossierMedical::with(['patient.user', 'proSante.user'])->findOrFail($id);
        $pdfPath = $this->pdfService->generateFicheMedicalePDF($dossier);
        // Retourner directement le fichier binaire pour responseType: blob dans Angular
        return response()->download($pdfPath, 'fiche-medicale-'.$dossier->id.'.pdf', ['Content-Type' => 'application/pdf']);
    }

}