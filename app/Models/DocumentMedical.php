<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentMedical extends Model
{
    use HasFactory;

   
    protected $fillable = ['nom', 'url_stockage', 'dossier_id'];
    
    public function dossier() { return $this->belongsTo(DossierMedical::class); }
}