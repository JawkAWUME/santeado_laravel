<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DossierMedical extends Model
{
    use HasFactory;

    protected $table = 'dossier_medicaux';

    protected $fillable = [
        'patient_id',
        'pro_sante_id',
        'resume',
        'date',
        'statut',                    // ✔ AJOUT — utilisé dans historique() queries
        'couverture_sociale',
        'personne_urgence',
        'indicatif_urgence',         // ✔ AJOUT — manquait : updateInfosUrgence() l'ignorait silencieusement
        'tel_personne_urgence',
        'antecedents',
        'examen_clinique',
        'examens_complementaires',
        'diagnostic_medical',
        'traitements',
        'evolution_suivi',           // ✔ AJOUT — colonne JSON directe lue/écrite par le controller
        'correspondances',           // ✔ AJOUT — colonne JSON directe lue/écrite par le controller
        'evolution_suivi_id',        // conservé — FK vers table dédiée si migration existante
        'correspondances_id',        // conservé — FK vers table dédiée si migration existante
    ];

    protected $casts = [
        'date'                    => 'date',
        'antecedents'             => 'array',
        'examen_clinique'         => 'array',
        'examens_complementaires' => 'array',
        'diagnostic_medical'      => 'array',
        'traitements'             => 'array',
        'evolution_suivi'         => 'array', // ✔ AJOUT — sans ce cast, le controller recevait un Model, pas un array
        'correspondances'         => 'array', // ✔ AJOUT — idem
    ];

    // ─────────────────────────────────────────────────────────────────────────
    //  Relations
    // ─────────────────────────────────────────────────────────────────────────

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function proSante()
    {
        return $this->belongsTo(ProSante::class);
    }

    public function documents()
    {
        return $this->hasMany(DocumentMedical::class);
    }

    public function documentsAnnexes()
    {
        return $this->hasMany(FichierMedical::class, 'dossier_id');
    }

    public function historiques()
    {
        return $this->hasMany(HistoriqueConsultation::class);
    }

    /**
     * ✔ RENOMMÉ : evolutionSuivi() → evolutionSuiviModel()
     *
     * Le nom 'evolutionSuivi' entrait en conflit avec la colonne JSON 'evolution_suivi'
     * (castée en array). Laravel résolvait l'attribut comme la relation → le controller
     * recevait un Model EvolutionSuivi au lieu d'un array, cassant tous les array_merge.
     */
    public function evolutionSuiviModel()
    {
        return $this->hasOne(EvolutionSuivi::class);
    }

    /**
     * ✔ RENOMMÉ : correspondances() → correspondancesModel()
     *
     * Même raison : la relation 'correspondances' masquait la colonne JSON du même nom.
     * $dossier->correspondances retournait le Model Correspondances au lieu de l'array JSON,
     * rendant updateCRH() et updateCRO() silencieusement sans effet.
     */
    public function correspondancesModel()
    {
        return $this->hasOne(Correspondances::class);
    }
}