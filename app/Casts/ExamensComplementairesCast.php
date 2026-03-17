<?php

namespace App\Casts;

use App\ValueObjects\ExamensComplementaires;
use App\ValueObjects\AnalyseBiologique;
use App\ValueObjects\TestSpecial;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class ExamensComplementairesCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        if (is_null($value)) {
            return new ExamensComplementaires();
        }

        $data = json_decode($value, true);

        return new ExamensComplementaires(
            analysesSanguines: isset($data['analyses_sanguines']) ? array_map(
                fn($item) => new AnalyseBiologique($item['nom'] ?? null, $item['valeur'] ?? null),
                $data['analyses_sanguines']
            ) : [],
            analysesUrines: isset($data['analyses_urines']) ? array_map(
                fn($item) => new AnalyseBiologique($item['nom'] ?? null, $item['valeur'] ?? null),
                $data['analyses_urines']
            ) : [],
            radiographies: $data['radiographies'] ?? [],
            echographies: $data['echographies'] ?? [],
            scanners: $data['scanners'] ?? [],
            irm: $data['irm'] ?? [],
            testsSpeciaux: isset($data['tests_speciaux']) ? array_map(
                fn($item) => new TestSpecial($item['nom'] ?? null, $item['resultat'] ?? null),
                $data['tests_speciaux']
            ) : [],
        );
    }

    public function set($model, string $key, $value, array $attributes)
    {
        if ($value instanceof ExamensComplementaires) {
            return json_encode([
                'analyses_sanguines' => array_map(fn($item) => $item->toArray(), $value->analysesSanguines),
                'analyses_urines' => array_map(fn($item) => $item->toArray(), $value->analysesUrines),
                'radiographies' => $value->radiographies,
                'echographies' => $value->echographies,
                'scanners' => $value->scanners,
                'irm' => $value->irm,
                'tests_speciaux' => array_map(fn($item) => $item->toArray(), $value->testsSpeciaux),
            ]);
        }

        return json_encode($value);
    }
}