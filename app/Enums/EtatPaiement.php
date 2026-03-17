<?php

namespace App\Enums;

enum EtatPaiement: string
{
    case NON_PAYEE = 'NON_PAYEE';
    case EN_ATTENTE = 'EN_ATTENTE';
    case PAYEE = 'PAYEE';
    case ECHEC = 'ECHEC';
}