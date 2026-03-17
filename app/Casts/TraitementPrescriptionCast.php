<?php

namespace App\Casts;

use App\ValueObjects\TraitementPrescription;
use App\ValueObjects\MedicamentPrescrit;
use App\ValueObjects\SoinsParamedicaux;
use App\ValueObjects\InterventionChirurgicale;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class TraitementPrescriptionCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        if (is_null($value)) {
            return new TraitementPrescription();
        }

        $data = json_decode($value, true);

        return new TraitementPrescription(
            medicaments: isset($data['medicaments']) ? array_map(
                fn($item) => new MedicamentPrescrit(
                    $item['nom'] ?? null,
                    $item['posologie'] ?? null,
                    $item['voie'] ?? null,
                    $item['duree'] ?? null,
                    $item['commentaire'] ?? null
                ),
                $data['medicaments']
            ) : [],
            soins: isset($data['soins']) ? array_map(
                fn($item) => new SoinsParamedicaux(
                    $item['type_soin'] ?? null,
                    $item['frequence'] ?? null,
                    $item['commentaire'] ?? null
                ),
                $data['soins']
            ) : [],
            interventions: isset($data['interventions']) ? array_map(
                fn($item) => new InterventionChirurgicale(
                    $item['nom'] ?? null,
                    isset($item['date_prevue']) ? \Carbon\Carbon::parse($item['date_prevue']) : null,
                    $item['objectif'] ?? null,
                    $item['commentaire'] ?? null
                ),
                $data['interventions']
            ) : [],
        );
    }

    public function set($model, string $key, $value, array $attributes)
    {
        if ($value instanceof TraitementPrescription) {
            return json_encode([
                'medicaments' => array_map(fn($item) => $item->toArray(), $value->medicaments),
                'soins' => array_map(fn($item) => $item->toArray(), $value->soins),
                'interventions' => array_map(fn($item) => $item->toArray(), $value->interventions),
            ]);
        }

        return json_encode($value);
    }
}