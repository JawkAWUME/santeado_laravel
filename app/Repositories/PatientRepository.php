<?php

namespace App\Repositories;

use App\Models\Patient;
use App\Enums\RoleUser;

class PatientRepository
{
    public function findByEmail(string $email): ?Patient
    {
        return Patient::whereHas('user', function($query) use ($email) {
            $query->where('email', $email);
        })->first();
    }

    public function findBySearchTerm(string $searchTerm)
    {
        return Patient::whereHas('user', function($query) use ($searchTerm) {
            $query->where('nom', 'LIKE', "%{$searchTerm}%")
                ->orWhere('prenom', 'LIKE', "%{$searchTerm}%")
                ->orWhere('email', 'LIKE', "%{$searchTerm}%");
        })->get();
    }

    public function findByMatricule(string $matricule): ?Patient
    {
        return Patient::where('matricule', $matricule)->first();
    }
}