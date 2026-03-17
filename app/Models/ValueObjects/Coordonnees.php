<?php

namespace App\ValueObjects;

class Coordonnees
{
    public function __construct(
        public ?string $adresse = null,
        public ?string $numeroTelephone = null,
        public ?string $email = null,
    ) {}
    
    public function toArray(): array
    {
        return [
            'adresse' => $this->adresse,
            'numero_telephone' => $this->numeroTelephone,
            'email' => $this->email,
        ];
    }
}