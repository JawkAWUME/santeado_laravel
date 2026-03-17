<?php

namespace App\Casts;

use App\ValueObjects\ExamenClinique;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class ExamenCliniqueCast implements CastsAttributes
{
    public function get($model, $key, $value, $attributes)
    {
        if (is_null($value)) {
            return new ExamenClinique();
        }

        $data = json_decode($value, true);
        
        return new ExamenClinique(
            poids: $data['poids'] ?? null,
            taille: $data['taille'] ?? null,
            tensionArterielle: $data['tensionArterielle'] ?? null,
            temperature: $data['temperature'] ?? null,
            frequenceCardiaque: $data['frequenceCardiaque'] ?? null,
            saturationOxygene: $data['saturationOxygene'] ?? null,
            bilanPhysique: $data['bilanPhysique'] ?? [],
            observations: $data['observations'] ?? [],
        );
    }

    public function set($model, $key, $value, $attributes)
    {
        if ($value instanceof ExamenClinique) {
            return json_encode($value->toArray());
        }
        
        return json_encode($value);
    }
}