<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use App\Models\Paiement;
use App\Models\User;
use App\Enums\RoleUser;
use App\Enums\EtatPaiement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PaiementWebController extends Controller
{
    /**
     * Constructeur
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:patient');
    }

    /**
     * Afficher la page de gestion des paiements
     */
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer les factures du patient (via les paiements)
        $factures = Facture::with([
                'paiement.patient.user',
                'paiement.professionnel.user'
            ])
            ->whereHas('paiement', function ($query) use ($user) {
                $query->where('patient_id', $user->id);
            })
            ->orderBy('date_emission', 'desc')
            ->get();
        
        // Enrichir les factures avec les données de paiement et calculer les montants
        $facturesEnrichies = $factures->map(function ($facture) {
            $paiement = $facture->paiement;
            $montantPaye = $paiement && $paiement->statut === 'SUCCES' ? ($paiement->montant ?? 0) : 0;
            $montantTotal = $facture->montant ?? 0;
            $montantASolder = max($montantTotal - $montantPaye, 0);
            $statut = $this->determinerStatutFacture($montantPaye, $montantASolder, $paiement?->statut);
            
            return [
                'id' => $facture->id,
                'numero' => $facture->numero,
                'date_emission' => $facture->date_emission->format('Y-m-d H:i:s'),
                'montant' => $montantTotal,
                'montant_paye' => $montantPaye,
                'montant_a_solder' => $montantASolder,
                'etat_paiement' => $statut,
                'url_pdf' => $facture->url_pdf ?? null,
                'paiement' => $paiement ? [
                    'id' => $paiement->id,
                    'montant' => $paiement->montant,
                    'methode' => $paiement->methode,
                    'date_paiement' => $paiement->date_paiement?->format('Y-m-d H:i:s'),
                    'statut' => $paiement->statut,
                    'patient' => $paiement->patient ? [
                        'id' => $paiement->patient->id,
                        'nom' => $paiement->patient->user->nom ?? '',
                        'prenom' => $paiement->patient->user->prenom ?? '',
                    ] : null,
                    'professionnel' => $paiement->professionnel ? [
                        'id' => $paiement->professionnel->id,
                        'nom' => $paiement->professionnel->user->nom ?? '',
                        'prenom' => $paiement->professionnel->user->prenom ?? '',
                    ] : null,
                ] : null,
            ];
        });

        // Calculer les totaux
        $totalFacture = $facturesEnrichies->sum('montant');
        $totalPaye = $facturesEnrichies->sum('montant_paye');
        $totalRestant = $facturesEnrichies->sum('montant_a_solder');

        // Récupérer les informations du patient pour l'affichage
        $patient = $user->patient ?? null;

        return view('patient.paiements', [
            'user' => $user,
            'patient' => $patient,
            'factures' => $facturesEnrichies->toJson(),
            'totalFacture' => $totalFacture,
            'totalPaye' => $totalPaye,
            'totalRestant' => $totalRestant,
        ]);
    }

    /**
     * Déterminer le statut d'une facture en fonction des montants
     */
    private function determinerStatutFacture($montantPaye, $montantASolder, $statutPaiement): string
    {
        if ($montantASolder == 0) {
            return 'SUCCES';
        }
        if ($montantPaye > 0 && $montantASolder > 0) {
            return 'PARTIEL';
        }
        if ($statutPaiement === 'ECHEC') {
            return 'ECHEC';
        }
        return 'EN_ATTENTE';
    }
}