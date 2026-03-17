<?php

namespace App\Repositories;

use App\Models\Facture;
use App\Models\Patient;

class FactureRepository
{
    public function findByPatientOrderByDateEmissionDesc(Patient $patient)
    {
        return Facture::whereHas('paiement', function($query) use ($patient) {
            $query->where('patient_id', $patient->id);
        })->orderBy('date_emission', 'desc')->get();
    }
    
    public function findByNumero(string $numero): ?Facture
    {
        return Facture::where('numero', $numero)->first();
    }
    
    public function findById(int $id): ?Facture
    {
        return Facture::find($id);
    }
    
    public function create(array $data): Facture
    {
        return Facture::create($data);
    }
    
    public function update(int $id, array $data): bool
    {
        return Facture::where('id', $id)->update($data);
    }
}