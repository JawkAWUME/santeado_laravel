<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MesureClinique extends Model
{
    use HasFactory;

    protected $fillable = ['date', 'valeur', 'courbe_clinique_id'];
    protected $casts = ['date' => 'date'];
    
    public function courbeClinique() { return $this->belongsTo(CourbeClinique::class); }
}