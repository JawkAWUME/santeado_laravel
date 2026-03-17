<?php
// app/Events/DossierMedicalMisAJour.php
namespace App\Events;

use App\Models\DossierMedical;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DossierMedicalMisAJour
{
    use Dispatchable, SerializesModels;

    public $dossierMedical;
    public $champModifie;
    public $ancienneValeur;
    public $nouvelleValeur;

    public function __construct(DossierMedical $dossierMedical, $champModifie, $ancienneValeur, $nouvelleValeur)
    {
        $this->dossierMedical = $dossierMedical;
        $this->champModifie = $champModifie;
        $this->ancienneValeur = $ancienneValeur;
        $this->nouvelleValeur = $nouvelleValeur;
    }
}