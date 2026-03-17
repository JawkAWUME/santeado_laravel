<?php

namespace App\Services;

use App\Models\DossierMedical;
use App\Models\Patient;
use App\Models\ProSante;
use App\Repositories\DossierMedicalRepository;
use App\Repositories\PatientRepository;
use App\Repositories\ProSanteRepository;
use App\ValueObjects\Antecedents;
use App\ValueObjects\ExamenClinique;
use App\ValueObjects\ExamensComplementaires;
use App\ValueObjects\DiagnosticMedical;
use App\ValueObjects\TraitementPrescription;
use Illuminate\Support\Collection;

class DossierMedicalService
{
    protected $dossierMedicalRepository;
    protected $patientRepository;
    protected $proSanteRepository;

    public function __construct(
        DossierMedicalRepository $dossierMedicalRepository,
        PatientRepository $patientRepository,
        ProSanteRepository $proSanteRepository
    ) {
        $this->dossierMedicalRepository = $dossierMedicalRepository;
        $this->patientRepository = $patientRepository;
        $this->proSanteRepository = $proSanteRepository;
    }

    /**
     * Créer un dossier médical pour un patient
     */
    public function creerDossier(int $patientId): DossierMedical
    {
        $patient = $this->patientRepository->findById($patientId);
        if (!$patient) {
            throw new \RuntimeException('Patient non trouvé');
        }

        $dossier = new DossierMedical();
        $dossier->patient_id = $patientId;
        $dossier->date = now();
        $dossier->save();

        return $dossier;
    }

    /**
     * Récupérer les dossiers d'un patient
     */
    public function getDossiersByPatientId(int $patientId): Collection
    {
        return $this->dossierMedicalRepository->findByPatientId($patientId);
    }

    /**
     * Récupérer les dossiers d'un professionnel de santé
     */
    public function getDossiersByProSanteId(int $proSanteId): Collection
    {
        return $this->dossierMedicalRepository->findByProSanteId($proSanteId);
    }

    /**
     * Récupérer tous les dossiers avec détails
     */
    public function getDossiers(): Collection
    {
        return $this->dossierMedicalRepository->findAllWithDetails();
    }

    /**
     * Rechercher des dossiers
     */
    public function searchDossiers(?int $patientId, ?string $filterDate, ?string $patientName): Collection
    {
        if ($patientId) {
            return $this->dossierMedicalRepository->findByPatientId($patientId);
        } elseif ($filterDate) {
            return $this->dossierMedicalRepository->findByDateCreation($filterDate);
        } elseif ($patientName) {
            return $this->dossierMedicalRepository->findByPatientNomContainingIgnoreCase($patientName);
        } else {
            return $this->dossierMedicalRepository->all();
        }
    }

    /**
     * Enregistrer les antécédents d'un dossier
     */
    public function enregistrerAntecedents(int $dossierId, Antecedents $antecedents): void
    {
        $dossier = $this->dossierMedicalRepository->findById($dossierId);
        if (!$dossier) {
            throw new \RuntimeException('Dossier introuvable');
        }

        $dossier->antecedents = $antecedents;
        $dossier->save();
    }

    /**
     * Enregistrer l'examen clinique d'un dossier
     */
    public function enregistrerExamenClinique(int $dossierId, ExamenClinique $examen): void
    {
        $dossier = $this->dossierMedicalRepository->findById($dossierId);
        if (!$dossier) {
            throw new \RuntimeException('Dossier introuvable');
        }

        $dossier->examen_clinique = $examen;
        $dossier->save();
    }

    /**
     * Enregistrer les examens complémentaires d'un dossier
     */
    public function enregistrerExamensComplementaires(int $dossierId, ExamensComplementaires $examens): void
    {
        $dossier = $this->dossierMedicalRepository->findById($dossierId);
        if (!$dossier) {
            throw new \RuntimeException('Dossier introuvable');
        }

        $dossier->examens_complementaires = $examens;
        $dossier->save();
    }

    /**
     * Enregistrer le diagnostic d'un dossier
     */
    public function enregistrerDiagnostic(int $dossierId, DiagnosticMedical $diagnostic): void
    {
        $dossier = $this->dossierMedicalRepository->findById($dossierId);
        if (!$dossier) {
            throw new \RuntimeException('Dossier introuvable');
        }

        $dossier->diagnostic_medical = $diagnostic;
        $dossier->save();
    }

    /**
     * Enregistrer les traitements d'un dossier
     */
    public function enregistrerTraitements(int $dossierId, TraitementPrescription $traitements): void
    {
        $dossier = $this->dossierMedicalRepository->findById($dossierId);
        if (!$dossier) {
            throw new \RuntimeException('Dossier introuvable');
        }

        $dossier->traitements = $traitements;
        $dossier->save();
    }

    /**
     * Générer des dossiers pour un patient
     */
    public function genererDossierPourPatient(int $patientId, int $nombreDossiers): void
    {
        $patient = $this->patientRepository->findById($patientId);
        if (!$patient) {
            throw new \RuntimeException('Patient introuvable');
        }

        $dossiers = [];
        for ($i = 0; $i < $nombreDossiers; $i++) {
            $dossiers[] = $this->creerDossierMedicalAleatoire($patient);
        }

        DossierMedical::insert($dossiers);
    }

    /**
     * Générer des dossiers pour un professionnel de santé
     */
    public function genererDossierPourPro(int $proId, int $nombreDossiers): void
    {
        $pro = $this->proSanteRepository->findById($proId);
        if (!$pro) {
            throw new \RuntimeException('Professionnel de santé introuvable');
        }

        $patients = $this->patientRepository->all();
        if ($patients->isEmpty()) {
            throw new \RuntimeException('Aucun patient trouvé pour générer les dossiers.');
        }

        $dossiers = [];
        for ($i = 0; $i < $nombreDossiers; $i++) {
            $patient = $patients->random();
            $dossiers[] = $this->creerDossierMedicalAleatoire($patient, $pro);
        }

        DossierMedical::insert($dossiers);
    }

    /**
     * Créer un dossier médical aléatoire
     */
    private function creerDossierMedicalAleatoire(Patient $patient, ?ProSante $pro = null): array
    {
        return [
            'patient_id' => $patient->id,
            'pro_sante_id' => $pro ? $pro->id : $this->proSanteRepository->all()->random()->id,
            'resume' => 'Dossier médical auto-généré pour ' . $patient->user->nom,
            'couverture_sociale' => 'CNAM',
            'personne_urgence' => 'Contact ' . $patient->user->nom . ' Famille',
            'tel_personne_urgence' => '77 123 45 67',
            'date' => now()->subDays(rand(0, 200)),
            'antecedents' => json_encode(new Antecedents(
                antecedentsMedicaux: ['Hypertension', 'Asthme'],
                antecedentsChirurgicaux: ['Appendicectomie en 2018'],
                antecedentsObstetricaux: ['Grossesse 2020'],
                antecedentsPsychologiques: ['Anxiété légère'],
                maladiesFamiliales: ['Diabète (père)', 'Cancer du sein (mère)'],
                allergies: ['Pénicilline']
            )),
            'examen_clinique' => json_encode(new ExamenClinique(
                poids: 75.0,
                taille: 1.78,
                tensionArterielle: '12/8',
                temperature: 37.2,
                frequenceCardiaque: 80,
                saturationOxygene: 98,
                bilanPhysique: [],
                observations: ['Bonne hygiène générale']
            )),
            'examens_complementaires' => json_encode(new ExamensComplementaires()),
            'diagnostic_medical' => json_encode(new DiagnosticMedical(
                diagnosticPrincipal: 'Contrôle général',
                codePrincipal: 'Z00.0',
                systemeCodification: 'CIM-10',
                diagnosticsSecondaires: []
            )),
            'traitements' => json_encode(new TraitementPrescription()),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}