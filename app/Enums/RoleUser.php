<?php

namespace App\Enums;

enum RoleUser: string
{
    case PATIENT = 'PATIENT';
    case PRO_SANTE = 'PRO_SANTE';
    case ADMIN = 'ADMIN';

    public function label(): string
    {
        return match($this) {
            self::ADMIN => 'Administrateur',
            self::PRO_SANTE => 'Professionnel de santé',
            self::PATIENT => 'Patient',
        };
    }
    
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}