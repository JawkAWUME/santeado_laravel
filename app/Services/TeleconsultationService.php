<?php

namespace App\Services;

use App\Models\Teleconsultation;
use App\Models\Message;
use App\Models\Patient;
use App\Models\ProSante;
use App\Repositories\TeleconsultationRepository;
use App\Repositories\MessageRepository;
use App\Repositories\PatientRepository;
use App\Repositories\ProSanteRepository;
use Carbon\Carbon;
use Illuminate\Support\Str;

class TeleconsultationService
{
    protected $teleconsultationRepository;
    protected $messageRepository;
    protected $patientRepository;
    protected $proSanteRepository;

    public function __construct(
        TeleconsultationRepository $teleconsultationRepository,
        MessageRepository $messageRepository,
        PatientRepository $patientRepository,
        ProSanteRepository $proSanteRepository
    ) {
        $this->teleconsultationRepository = $teleconsultationRepository;
        $this->messageRepository = $messageRepository;
        $this->patientRepository = $patientRepository;
        $this->proSanteRepository = $proSanteRepository;
    }

    /**
     * Planifier une téléconsultation
     */
    public function planifierTeleconsultation(int $patientId, int $medecinId, Carbon $dateHeure): Teleconsultation
    {
        if ($dateHeure->isPast()) {
            throw new \InvalidArgumentException('La date de consultation doit être ultérieure à l\'heure actuelle.');
        }

        // Empêcher les doublons
        if ($this->teleconsultationRepository->existsByProSanteIdAndDateHeure($medecinId, $dateHeure)) {
            throw new \RuntimeException('Ce créneau est déjà pris pour ce médecin.');
        }

        $patient = $this->patientRepository->findById($patientId);
        $medecin = $this->proSanteRepository->findById($medecinId);

        if (!$patient || !$medecin) {
            throw new \RuntimeException('Patient ou médecin non trouvé.');
        }

        $teleconsultation = new Teleconsultation();
        $teleconsultation->patient_id = $patientId;
        $teleconsultation->pro_sante_id = $medecinId;
        $teleconsultation->date_heure = $dateHeure;
        $teleconsultation->statut = 'EN_ATTENTE';
        $teleconsultation->lien_video = $this->genererLienVideoSecurise();

        return $this->teleconsultationRepository->save($teleconsultation);
    }

    /**
     * Envoyer un message dans une téléconsultation
     */
    public function envoyerMessage(int $teleconsultationId, int $expediteurId, string $contenu): Message
    {
        $teleconsultation = $this->teleconsultationRepository->findById($teleconsultationId);
        if (!$teleconsultation) {
            throw new \RuntimeException('Téléconsultation non trouvée.');
        }

        // Vérifier que l'expéditeur est bien impliqué
        if ($teleconsultation->patient_id !== $expediteurId && $teleconsultation->pro_sante_id !== $expediteurId) {
            throw new \RuntimeException('Vous n\'êtes pas autorisé à participer à cette consultation.');
        }

        $message = new Message();
        $message->teleconsultation_id = $teleconsultationId;
        $message->expediteur_id = $expediteurId;
        $message->contenu = $contenu;
        $message->date_envoi = Carbon::now();

        return $this->messageRepository->save($message);
    }

    /**
     * Récupérer les messages d'une consultation
     */
    public function getMessages(int $teleconsultationId)
    {
        return $this->messageRepository->findByTeleconsultationIdOrderByDateEnvoiAsc($teleconsultationId);
    }

    /**
     * Générer un lien de visio sécurisé
     */
    private function genererLienVideoSecurise(): string
    {
        $base = 'https://meet.jit.si/';
        $identifiant = 'teleconsult-' . Str::random(8);
        return $base . $identifiant;
    }

    /**
     * Annuler une téléconsultation
     */
    public function annulerTeleconsultation(int $consultationId, int $demandeurId): void
    {
        $teleconsultation = $this->teleconsultationRepository->findById($consultationId);
        if (!$teleconsultation) {
            throw new \RuntimeException('Téléconsultation non trouvée.');
        }

        if ($teleconsultation->patient_id !== $demandeurId && $teleconsultation->pro_sante_id !== $demandeurId) {
            throw new \RuntimeException('Vous ne pouvez pas annuler cette téléconsultation.');
        }

        $teleconsultation->statut = 'ANNULEE';
        $this->teleconsultationRepository->save($teleconsultation);
    }
}