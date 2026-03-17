<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = ['note', 'commentaire', 'patient_id', 'pro_sante_id'];
    
    public function patient() { return $this->belongsTo(Patient::class); }
    public function proSante() { return $this->belongsTo(ProSante::class, 'pro_sante_id'); }
}