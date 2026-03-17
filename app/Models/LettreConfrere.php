<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LettreConfrere extends CorrespondanceMedicale
{
    use HasFactory;

    protected $fillable = [
        'motif_consultation', 'resultats_examens',
        'diagnostic', 'traitement_propose', 'recommandations_suivi'
    ];

    protected $casts = [
        'resultats_examens' => 'array',
        'traitement_propose' => 'array',
        'recommandations_suivi' => 'array',
    ];
}