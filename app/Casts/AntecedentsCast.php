<?php

namespace App\Casts;

use App\ValueObjects\Antecedents;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use InvalidArgumentException;

class AntecedentsCast implements CastsAttributes
{
    public function get($model, $key, $value, $attributes)
    {
        if (is_null($value)) {
            return new Antecedents();
        }

        $data = json_decode($value, true);
        
        return new Antecedents(
            antecedentsMedicaux: $data['antecedentsMedicaux'] ?? [],
            antecedentsChirurgicaux: $data['antecedentsChirurgicaux'] ?? [],
            antecedentsObstetricaux: $data['antecedentsObstetricaux'] ?? [],
            antecedentsPsychologiques: $data['antecedentsPsychologiques'] ?? [],
            maladiesFamiliales: $data['maladiesFamiliales'] ?? [],
            allergies: $data['allergies'] ?? [],
        );
    }

    public function set($model, $key, $value, $attributes)
    {
        if ($value instanceof Antecedents) {
            return json_encode([
                'antecedentsMedicaux' => $value->antecedentsMedicaux,
                'antecedentsChirurgicaux' => $value->antecedentsChirurgicaux,
                'antecedentsObstetricaux' => $value->antecedentsObstetricaux,
                'antecedentsPsychologiques' => $value->antecedentsPsychologiques,
                'maladiesFamiliales' => $value->maladiesFamiliales,
                'allergies' => $value->allergies,
            ]);
        }

        if (is_array($value)) {
            return json_encode($value);
        }

        throw new InvalidArgumentException('Valeur doit être une instance de Antecedents ou un tableau');
    }
}