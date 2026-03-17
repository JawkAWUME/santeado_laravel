<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Correspondances extends Model
{
    use HasFactory;

    protected $fillable = [
        'compte_rendu_hospitalisation_id',
        'compte_rendu_operatoire_id',
        'lettre_confrere_id'
    ];

    public function compteRenduHospitalisation() {
        return $this->belongsTo(CompteRenduHospitalisation::class);
    }
    
    public function compteRenduOperatoire() {
        return $this->belongsTo(CompteRenduOperatoire::class);
    }
    
    public function lettreConfrere() {
        return $this->belongsTo(LettreConfrere::class);
    }
}