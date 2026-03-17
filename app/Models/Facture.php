<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'patient_id',
        'pro_sante_id',
        'montant',
        'etat_paiement',
        'date_emission',
        'date_echeance',
        'url_pdf',
        'description',
    ];

    protected $casts = [
        'date_emission' => 'date',
        'date_echeance' => 'date',
        'montant' => 'float',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function professionnel(): BelongsTo
    {
        return $this->belongsTo(ProSante::class, 'pro_sante_id');
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }

    public function getMontantPayeAttribute(): float
    {
        return $this->paiements()
            ->where('statut', 'SUCCES')
            ->sum('montant');
    }

    public function getMontantRestantAttribute(): float
    {
        return max($this->montant - $this->montant_paye, 0);
    }

    public function getStatutCalculeAttribute(): string
    {
        $montantPaye = $this->montant_paye;
        if ($montantPaye >= $this->montant) {
            return 'SUCCES';
        }
        if ($montantPaye > 0) {
            return 'PARTIEL';
        }
        return $this->etat_paiement ?? 'EN_ATTENTE';
    }
}