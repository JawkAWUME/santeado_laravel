<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'matricule', 'latitude', 'lieu_naissance',
        'date_naissance', 'longitude', 'situation_familiale'
    ];

    protected $casts = ['date_naissance' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function dossierMedicaux() { return $this->hasMany(DossierMedical::class); }
    public function rendezVous() { return $this->hasMany(RendezVous::class); }
    public function paiements() { return $this->hasMany(Paiement::class); }
}