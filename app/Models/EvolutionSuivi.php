<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvolutionSuivi extends Model
{
    use HasFactory;

    protected $fillable = [
        'notes_evolution', 'consultations_suivi',
        'dossier_medical_id'
    ];

    protected $casts = [
        'notes_evolution' => 'array',
        'consultations_suivi' => 'array'
    ];

    public function dossierMedical() { return $this->belongsTo(DossierMedical::class); }
    public function courbes() { return $this->hasMany(CourbeClinique::class); }
}