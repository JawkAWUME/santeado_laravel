<?php

namespace Database\Seeders;

use App\Models\Paiement;
use App\Models\Facture;
use App\Models\Patient;
use App\Models\ProSante;
use App\Enums\EtatPaiement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PaiementSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::all();
        $pros = ProSante::all();

        if ($patients->isEmpty() || $pros->isEmpty()) {
            echo "⚠️  Pas de patients ou de professionnels en base. Fixtures annulées.\n";
            return;
        }

        // Créer d'abord des factures
        $factures = [];
        for ($i = 1; $i <= 15; $i++) {
            $facture = Facture::create([
                'numero' => 'FAC-' . (2024000 + $i),
                'date_emission' => now()->subDays(rand(1, 30)),
                'montant' => rand(5000, 50000),
                'etat_paiement' => EtatPaiement::cases()[rand(0, 3)],
            ]);
            $factures[] = $facture;
        }

        // Créer des paiements
        for ($i = 1; $i <= 20; $i++) {
            $paiement = Paiement::create([
                'montant' => rand(5000, 50000),
                'date_paiement' => now()->subDays(rand(1, 60)),
                'patient_id' => $patients->random()->id,
                'professionnel_id' => $pros->random()->id,
                'facture_id' => rand(0, 1) ? $factures[array_rand($factures)]->id : null,
                'methode' => ['Carte', 'MobileMoney', 'Virement'][rand(0, 2)],
                'statut' => ['SUCCES', 'ECHEC', 'EN_ATTENTE'][rand(0, 2)],
                'reference' => 'PAY-' . strtoupper(Str::random(10)),
            ]);
        }

        echo "Fixtures paiements créées avec succès\n";
    }
}