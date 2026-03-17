<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourbeClinique extends Model
{
    use HasFactory;

    protected $fillable = ['type', 'evolution_suivi_id'];
    
    public function evolutionSuivi() { return $this->belongsTo(EvolutionSuivi::class); }
    public function mesures() { return $this->hasMany(MesureClinique::class); }
}