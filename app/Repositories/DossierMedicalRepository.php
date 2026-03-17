<?php

namespace App\Repositories;

use App\Models\DossierMedical;
use Illuminate\Support\Carbon;

class DossierMedicalRepository
{
    public function findByPatientId(int $patientId)
    {
        return DossierMedical::with(['patient', 'proSante'])
            ->where('patient_id', $patientId)
            ->get();
    }

    public function findByDateCreation(Carbon $date)
    {
        return DossierMedical::whereDate('date', $date)->get();
    }
}