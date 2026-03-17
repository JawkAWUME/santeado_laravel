<?php

namespace App\Casts;

use App\ValueObjects\DiagnosticMedical;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class DiagnosticMedicalCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        if (is_null($value)) {
            return new DiagnosticMedical();
        }

        $data = json_decode($value, true);

        return new DiagnosticMedical(
            diagnosticPrincipal: $data['diagnostic_principal'] ?? null,
            codePrincipal: $data['code_principal'] ?? null,
            systemeCodification: $data['systeme_codification'] ?? null,
            diagnosticsSecondaires: $data['diagnostics_secondaires'] ?? [],
        );
    }

    public function set($model, string $key, $value, array $attributes)
    {
        if ($value instanceof DiagnosticMedical) {
            return json_encode([
                'diagnostic_principal' => $value->diagnosticPrincipal,
                'code_principal' => $value->codePrincipal,
                'systeme_codification' => $value->systemeCodification,
                'diagnostics_secondaires' => $value->diagnosticsSecondaires,
            ]);
        }

        if (is_array($value)) {
            return json_encode($value);
        }

        throw new \InvalidArgumentException('Valeur doit être une instance de DiagnosticMedical ou un tableau');
    }
}