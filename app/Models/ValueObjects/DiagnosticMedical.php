<?php

namespace App\ValueObjects;

class DiagnosticMedical
{
    public function __construct(
        public ?string $diagnosticPrincipal = null,
        public ?string $codePrincipal = null,
        public ?string $systemeCodification = null,
        public ?array $diagnosticsSecondaires = [],
    ) {}
}