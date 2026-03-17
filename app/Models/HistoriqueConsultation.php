<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueConsultation extends Model
{
    use HasFactory;

    protected $fillable = ['date', 'notes', 'traitement', 'dossier_id'];
    protected $casts = ['date' => 'date'];
    
    public function dossier() { return $this->belongsTo(DossierMedical::class); }
}