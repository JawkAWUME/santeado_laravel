<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompteRenduHospitalisation extends CorrespondanceMedicale
{
    use HasFactory;

    protected $fillable = [
        'date_admission', 'date_sortie', 'diagnostic_admission',
        'diagnostic_sortie', 'examens_effectues', 'traitements',
        'evolution', 'recommandations_sortie'
    ];

    protected $casts = [
        'date_admission' => 'date',
        'date_sortie' => 'date',
        'diagnostic_admission' => 'array',
        'diagnostic_sortie' => 'array',
        'examens_effectues' => 'array',
        'traitements' => 'array',
        'evolution' => 'array',
        'recommandations_sortie' => 'array',
    ];
}