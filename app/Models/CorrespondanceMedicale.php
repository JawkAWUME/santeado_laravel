<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

abstract class CorrespondanceMedicale extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_redaction', 'auteur_id', 'destinataire_id',
        'patient_id'
    ];

    protected $casts = ['date_redaction' => 'date'];
    
    public function auteur() { return $this->belongsTo(ProSante::class, 'auteur_id'); }
    public function destinataire() { return $this->belongsTo(ProSante::class, 'destinataire_id'); }
    public function patient() { return $this->belongsTo(Patient::class); }
}