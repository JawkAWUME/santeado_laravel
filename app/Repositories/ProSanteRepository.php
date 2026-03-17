<?php

namespace App\Repositories;

use App\Models\ProSante;

class ProSanteRepository
{
    public function findBySpecialiteContainingIgnoreCase(string $specialite)
    {
        return ProSante::where('specialite', 'LIKE', "%{$specialite}%")->get();
    }

    public function findByNomPrenomOrSpecialite(?string $nom, ?string $specialite)
    {
        return ProSante::whereHas('user', function($query) use ($nom) {
                if ($nom) {
                    $query->where('nom', 'LIKE', "%{$nom}%")
                        ->orWhere('prenom', 'LIKE', "%{$nom}%");
                }
            })
            ->when($specialite, function($query) use ($specialite) {
                return $query->where('specialite', 'LIKE', "%{$specialite}%");
            })
            ->get();
    }

    public function findBySpecialite(string $specialite)
    {
        return ProSante::where('specialite', $specialite)->get();
    }

    public function findByTarifLessThanEqual(float $tarif)
    {
        return ProSante::where('tarif', '<=', $tarif)->get();
    }

    public function findByNomIgnoreCaseAndPrenomIgnoreCase(string $nom, string $prenom): ?ProSante
    {
        return ProSante::whereHas('user', function($query) use ($nom, $prenom) {
            $query->where('nom', 'ILIKE', $nom)
                ->where('prenom', 'ILIKE', $prenom);
        })->first();
    }
    
    public function findById(int $id): ?ProSante
    {
        return ProSante::find($id);
    }
    
    public function create(array $data): ProSante
    {
        return ProSante::create($data);
    }
    
    public function update(int $id, array $data): bool
    {
        return ProSante::where('id', $id)->update($data);
    }
}