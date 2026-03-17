<?php

namespace App\ValueObjects;

class ExamenClinique
{
    public function __construct(
        public ?float $poids = null,
        public ?float $taille = null,
        public ?string $tensionArterielle = null,
        public ?float $temperature = null,
        public ?int $frequenceCardiaque = null,
        public ?int $saturationOxygene = null,
        public ?array $bilanPhysique = [],
        public ?array $observations = [],
    ) {}
}