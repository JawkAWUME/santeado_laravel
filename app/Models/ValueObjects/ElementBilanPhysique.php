<?php

namespace App\ValueObjects;

class ElementBilanPhysique
{
    public function __construct(
        public ?string $partie = null,
        public ?string $observation = null,
    ) {}
    
    public function toArray(): array
    {
        return [
            'partie' => $this->partie,
            'observation' => $this->observation,
        ];
    }
}