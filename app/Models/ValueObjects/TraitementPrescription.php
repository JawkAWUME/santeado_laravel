<?php

namespace App\ValueObjects;

class TraitementPrescription
{
    public function __construct(
        public ?array $medicaments = [],
        public ?array $soins = [],
        public ?array $interventions = [],
    ) {}
}