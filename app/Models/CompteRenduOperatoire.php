<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompteRenduOperatoire extends CorrespondanceMedicale
{
    use HasFactory;

    protected $fillable = [
        'nom_intervention', 'indication_operatoire',
        'description_acte', 'complications', 'conclusion'
    ];

    protected $casts = ['complications' => 'array'];
}