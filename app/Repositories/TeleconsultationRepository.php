<?php

namespace App\Repositories;

use App\Models\Teleconsultation;
use Illuminate\Support\Carbon;

class TeleconsultationRepository
{
    public function existsByProSanteIdAndDateHeure(int $medecinId, Carbon $dateHeure): bool
    {
        return Teleconsultation::where('pro_sante_id', $medecinId)
            ->where('date_heure', $dateHeure)
            ->exists();
    }
    
    public function findById(int $id): ?Teleconsultation
    {
        return Teleconsultation::find($id);
    }
    
    public function findByPatientId(int $patientId)
    {
        return Teleconsultation::where('patient_id', $patientId)->get();
    }
    
    public function findByProSanteId(int $proSanteId)
    {
        return Teleconsultation::where('pro_sante_id', $proSanteId)->get();
    }
    
    public function findByStatut(string $statut)
    {
        return Teleconsultation::where('statut', $statut)->get();
    }
    
    public function create(array $data): Teleconsultation
    {
        return Teleconsultation::create($data);
    }
    
    public function update(int $id, array $data): bool
    {
        return Teleconsultation::where('id', $id)->update($data);
    }
}