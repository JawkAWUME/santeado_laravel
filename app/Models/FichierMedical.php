<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\TypeDocumentAnnexe;

class FichierMedical extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_fichier', 'type_mime', 'chemin_acces',
        'date_ajout', 'type_document', 'dossier_id'
    ];

    protected $casts = [
        'type_document' => TypeDocumentAnnexe::class,
        'date_ajout' => 'datetime'
    ];

    public function dossier() { return $this->belongsTo(DossierMedical::class); }
}