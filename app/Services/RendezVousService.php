<?php

namespace App\Services;

use App\Models\RendezVous;
use App\Models\Patient;
use App\Models\ProSante;
use App\Repositories\RendezVousRepository;
use App\Repositories\PatientRepository;
use App\Repositories\ProSanteRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class RendezVousService
{
    protected $rendezVousRepository;
    protected $patientRepository;
    protected $proSanteRepository;

    public function __construct(
        RendezVousRepository $rendezVousRepository,
        PatientRepository $patientRepository,
        ProSanteRepository $proSanteRepository
    ) {
        $this->rendezVousRepository = $rendezVousRepository;
        $this->patientRepository = $patientRepository;
        $this->proSanteRepository = $proSanteRepository;
    }

    /**
     * Envoyer des rappels pour les rendez-vous à venir
     */
    public function envoyerRappels()
    {
        $maintenant = Carbon::now();
        $dansTroisHeures = $maintenant->copy()->addHours(3);

        $rdvs = $this->rendezVousRepository->findByDateHeureBetween($maintenant, $dansTroisHeures);

        foreach ($rdvs as $rdv) {
            if (!$this->rappelDejaEnvoye($rdv)) {
                $patient = $rdv->patient;
                $email = $patient->user->email;
                $phone = $patient->user->numero_telephone;
                $nom = $patient->user->nom;
                $date = $rdv->date_heure->format('d/m/Y à H:i');

                $contenu = "Bonjour $nom, ceci est un rappel pour votre rendez-vous prévu le $date";

                // Envoyer email (à implémenter)
                // $this->emailService->envoyerEmail($email, "Rappel de rendez-vous", $contenu);

                // Envoyer notification WebSocket (à implémenter)

                Log::info("Rappel envoyé pour le rendez-vous $rdv->id à $email");
            }
        }
    }

    /**
     * Mettre à jour les statuts des rendez-vous passés
     */
    public function mettreAJourStatuts()
    {
        $maintenant = Carbon::now();
        $anciens = $this->rendezVousRepository->findByDateHeureBefore($maintenant);

        foreach ($anciens as $rdv) {
            if ($rdv->statut === 'EN_ATTENTE') {
                $rdv->statut = 'NON_HONORE';
                $rdv->save();
            }
        }
    }

    private function rappelDejaEnvoye(RendezVous $rdv): bool
    {
        // Implémentation de logique pour éviter de renvoyer le rappel
        return false;
    }

    /**
     * Créer un rendez-vous
     */
    public function creerRendezVous(array $data): RendezVous
    {
        $rdv = new RendezVous();
        $rdv->date_heure = Carbon::parse($data['date_heure']);
        $rdv->statut = 'EN_ATTENTE';

        // Récupérer le patient
        $patient = $this->patientRepository->findByNomIgnoreCaseAndPrenomIgnoreCase(
            $data['patient']['nom'],
            $data['patient']['prenom']
        );

        if (!$patient) {
            throw new \RuntimeException('Patient non trouvé');
        }
        $rdv->patient_id = $patient->id;

        // Gestion du professionnel
        if (isset($data['pro_sante_id'])) {
            $proSante = $this->proSanteRepository->findById($data['pro_sante_id']);
            if (!$proSante) {
                throw new \RuntimeException('Professionnel non trouvé');
            }
            $rdv->pro_sante_id = $proSante->id;
        } else {
            // Trouver automatiquement un professionnel disponible
            $proDisponible = $this->trouverProSanteDisponible(
                $rdv->date_heure,
                $data['specialite'] ?? null
            );

            if (!$proDisponible) {
                throw new \RuntimeException('Aucun professionnel disponible trouvé pour cette date et créneau');
            }
            $rdv->pro_sante_id = $proDisponible->id;
        }

        $rdv->save();
        return $rdv;
    }

    /**
     * Trouver un professionnel disponible
     */
    private function trouverProSanteDisponible(Carbon $dateHeure, ?string $specialite): ?ProSante
    {
        // Récupérer les professionnels par spécialité si spécifiée
        $professionnels = $specialite 
            ? $this->proSanteRepository->findBySpecialite($specialite)
            : $this->proSanteRepository->all();

        foreach ($professionnels as $pro) {
            if ($this->verifierDisponibilite($pro, $dateHeure)) {
                return $pro;
            }
        }

        // Si aucun professionnel de la spécialité n'est disponible, chercher dans toutes les spécialités
        $tousLesProfessionnels = $this->proSanteRepository->all();
        foreach ($tousLesProfessionnels as $pro) {
            if ($this->verifierDisponibilite($pro, $dateHeure)) {
                return $pro;
            }
        }

        return null;
    }

    /**
     * Vérifier la disponibilité d'un professionnel
     */
    private function verifierDisponibilite(ProSante $pro, Carbon $dateHeure): bool
    {
        // Vérifier s'il n'y a pas déjà un rendez-vous à cette date/heure
        $rdvExistants = $this->rendezVousRepository->findByProsanteAndDateHeure($pro, $dateHeure);

        // Vérifier les horaires de travail
        $dansLesHoraires = $this->estDansLesHorairesTravail($pro, $dateHeure);

        return $rdvExistants->isEmpty() && $dansLesHoraires;
    }

    /**
     * Vérifier si la date/heure est dans les horaires de travail
     */
    private function estDansLesHorairesTravail(ProSante $pro, Carbon $dateHeure): bool
    {
        $jour = $dateHeure->dayOfWeek;
        $heure = $dateHeure->hour;

        // Exemple basique : du lundi au vendredi, 8h-18h
        return !in_array($jour, [Carbon::SATURDAY, Carbon::SUNDAY]) 
            && $heure >= 8 && $heure <= 18;
    }

    /**
     * Obtenir les créneaux disponibles pour un professionnel à une date donnée
     */
    public function getCreneauxDisponibles(int $proId, Carbon $date): array
    {
        $start = $date->copy()->setHour(9)->setMinute(0);
        $end = $date->copy()->setHour(17)->setMinute(0);

        $existants = $this->rendezVousRepository->findByProsanteIdAndDateHeureAfterOrderByDateHeureAsc($proId, $start);

        $allSlots = [];
        for ($t = $start; $t->lte($end->copy()->subMinutes(30)); $t->addMinutes(30)) {
            $allSlots[] = $t->copy();
        }

        $pris = $existants->filter(function ($rdv) use ($date) {
            return $rdv->date_heure->toDateString() === $date->toDateString();
        })->pluck('date_heure')->toSet();

        return array_filter($allSlots, function ($slot) use ($pris) {
            return !$pris->contains($slot);
        });
    }

    /**
     * Statistiques hebdomadaires pour un professionnel
     */
    public function statistiquesHebdo(int $professionnelId): array
    {
        $start = Carbon::now()->startOfWeek();
        $end = $start->copy()->addDays(7);

        $rdvs = $this->rendezVousRepository->findByProsanteIdAndDateHeureAfterOrderByDateHeureAsc($professionnelId, $start);

        $total = $rdvs->filter(function ($rdv) use ($end) {
            return $rdv->date_heure->lt($end);
        })->count();

        $annules = $rdvs->filter(function ($rdv) {
            return strtoupper($rdv->statut) === 'ANNULÉ';
        })->count();

        return [
            'totalRendezVous' => $total,
            'annulations' => $annules,
            'tauxAnnulation' => $total > 0 ? ($annules * 100.0 / $total) : 0,
        ];
    }

    /**
     * Annuler un rendez-vous
     */
    public function annulerRendezVous(int $id): void
    {
        $rdv = $this->rendezVousRepository->findById($id);
        if (!$rdv) {
            throw new \RuntimeException('Rendez-vous non trouvé');
        }

        $rdv->statut = 'ANNULÉ';
        $rdv->save();
    }

    /**
     * Lister les rendez-vous par patient
     */
    public function listerRendezVousParPatient(int $patientId)
    {
        return $this->rendezVousRepository->findByPatientId($patientId);
    }

    /**
     * Lister les rendez-vous par professionnel
     */
    public function listerRendezVousParPro(int $proSanteId)
    {
        return $this->rendezVousRepository->findByProSanteId($proSanteId);
    }

    /**
     * Rechercher des professionnels selon des critères
     */
    public function rechercherProfessionnels(array $criteres)
    {
        $all = $this->proSanteRepository->all();

        $filtered = $all->filter(function ($pro) use ($criteres) {
            if (isset($criteres['specialite']) && !str_contains(strtolower($pro->specialite), strtolower($criteres['specialite']))) {
                return false;
            }

            if (isset($criteres['tarif_max']) && $pro->tarif > $criteres['tarif_max']) {
                return false;
            }

            if (isset($criteres['latitude']) && isset($criteres['longitude']) && isset($criteres['rayon_km'])) {
                $distance = $this->calculerDistance(
                    $criteres['latitude'], $criteres['longitude'],
                    $pro->latitude, $pro->longitude
                );

                if ($distance > $criteres['rayon_km']) {
                    return false;
                }
            }

            return true;
        });

        // Calculer les distances et trier
        if (isset($criteres['latitude']) && isset($criteres['longitude'])) {
            $filtered = $filtered->map(function ($pro) use ($criteres) {
                $pro->distance_km = $this->calculerDistance(
                    $criteres['latitude'], $criteres['longitude'],
                    $pro->latitude, $pro->longitude
                );
                return $pro;
            })->sortBy('distance_km');
        }

        return $filtered;
    }

    /**
     * Calculer la distance entre deux points (formule haversine)
     */
    private function calculerDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $R = 6371; // Rayon de la Terre en km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $R * $c;
    }
}