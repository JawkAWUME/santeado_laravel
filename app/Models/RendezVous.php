<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    use HasFactory;
    protected $table = 'rendez_vous';

    protected $fillable = ['date_heure', 'statut', 'patient_id', 'pro_sante_id'];
    protected $casts = ['date_heure' => 'datetime'];
    
    public function patient() { return $this->belongsTo(Patient::class); }
    public function proSante() { return $this->belongsTo(ProSante::class, 'pro_sante_id'); }
}