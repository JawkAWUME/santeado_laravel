<?php

namespace App\ValueObjects;

class TestSpecial
{
    public function __construct(
        public ?string $nom = null,
        public ?string $resultat = null,
    ) {}
    
    public function toArray(): array
    {
        return [
            'nom' => $this->nom,
            'resultat' => $this->resultat,
        ];
    }
}