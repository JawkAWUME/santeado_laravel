<?php

namespace App\ValueObjects;

use Carbon\Carbon;

class ConsultationSuivi
{
    public function __construct(
        public ?Carbon $date = null,
        public ?string $medecin = null,
        public ?string $resume = null,
    ) {}
    
    public function toArray(): array
    {
        return [
            'date' => $this->date?->toDateString(),
            'medecin' => $this->medecin,
            'resume' => $this->resume,
        ];
    }
}