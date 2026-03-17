<?php

namespace App\ValueObjects;

class AnalyseBiologique
{
    public function __construct(
        public ?string $nom = null,
        public ?string $valeur = null,
    ) {}
    
    public function toArray(): array
    {
        return [
            'nom' => $this->nom,
            'valeur' => $this->valeur,
        ];
    }
}