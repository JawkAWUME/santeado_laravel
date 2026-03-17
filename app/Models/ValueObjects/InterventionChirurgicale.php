<?php

namespace App\ValueObjects;

use Carbon\Carbon;

class InterventionChirurgicale
{
    public function __construct(
        public ?string $nom = null,
        public ?Carbon $datePrevue = null,
        public ?string $objectif = null,
        public ?string $commentaire = null,
    ) {}
    
    public function toArray(): array
    {
        return [
            'nom' => $this->nom,
            'date_prevue' => $this->datePrevue?->toDateString(),
            'objectif' => $this->objectif,
            'commentaire' => $this->commentaire,
        ];
    }
}