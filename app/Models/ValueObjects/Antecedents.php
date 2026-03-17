<?php

namespace App\ValueObjects;

class Antecedents
{
    public function __construct(
        public ?array $antecedentsMedicaux = [],
        public ?array $antecedentsChirurgicaux = [],
        public ?array $antecedentsObstetricaux = [],
        public ?array $antecedentsPsychologiques = [],
        public ?array $maladiesFamiliales = [],
        public ?array $allergies = [],
    ) {}
}