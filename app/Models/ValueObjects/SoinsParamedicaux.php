<?php

namespace App\ValueObjects;

class SoinsParamedicaux
{
    public function __construct(
        public ?string $typeSoin = null,
        public ?string $frequence = null,
        public ?string $commentaire = null,
    ) {}
    
    public function toArray(): array
    {
        return [
            'type_soin' => $this->typeSoin,
            'frequence' => $this->frequence,
            'commentaire' => $this->commentaire,
        ];
    }
}