<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teleconsultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id', 'pro_sante_id', 'date_heure',
        'statut', 'lien_video', 'notes'
    ];

    protected $casts = ['date_heure' => 'datetime'];
    
    public function patient() { return $this->belongsTo(Patient::class); }
    public function proSante() { return $this->belongsTo(ProSante::class); }
}