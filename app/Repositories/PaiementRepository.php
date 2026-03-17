<?php

namespace App\Repositories;

use App\Models\Paiement;
use Illuminate\Support\Carbon;

class PaiementRepository
{
    public function findLatestByPatient(int $patientId): ?Paiement
    {
        return Paiement::where('patient_id', $patientId)
            ->latest('date_paiement')
            ->first();
    }

    public function countFailuresRecentes(int $patientId, Carbon $since): int
    {
        return Paiement::where('patient_id', $patientId)
            ->where('statut', 'ECHEC')
            ->where('date_paiement', '>=', $since)
            ->count();
    }

    public function sumMontantByPatientAndPro(int $patientId, int $proId): float
    {
        return Paiement::where('patient_id', $patientId)
            ->where('professionnel_id', $proId)
            ->sum('montant');
    }
}