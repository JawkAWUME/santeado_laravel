<?php

namespace App\ValueObjects;

class MedicamentPrescrit
{
    public function __construct(
        public ?string $nom = null,
        public ?string $posologie = null,
        public ?string $voie = null,
        public ?int $duree = null,
        public ?string $commentaire = null,
    ) {}
    
    public function toArray(): array
    {
        return [
            'nom' => $this->nom,
            'posologie' => $this->posologie,
            'voie' => $this->voie,
            'duree' => $this->duree,
            'commentaire' => $this->commentaire,
        ];
    }
}