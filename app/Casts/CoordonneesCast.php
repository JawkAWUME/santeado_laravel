<?php

namespace App\Casts;

use App\ValueObjects\Coordonnees;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class CoordonneesCast implements CastsAttributes
{
    public function get($model, $key, $value, $attributes)
    {
        return new Coordonnees(
            adresse: $attributes['adresse'] ?? null,
            numeroTelephone: $attributes['numero_telephone'] ?? null,
            email: $attributes['email'] ?? null,
        );
    }

    public function set($model, $key, $value, $attributes)
    {
        if ($value instanceof Coordonnees) {
            return [
                'adresse' => $value->adresse,
                'numero_telephone' => $value->numeroTelephone,
                'email' => $value->email,
            ];
        }
        
        return [
            'adresse' => $value['adresse'] ?? null,
            'numero_telephone' => $value['numero_telephone'] ?? null,
            'email' => $value['email'] ?? null,
        ];
    }
}