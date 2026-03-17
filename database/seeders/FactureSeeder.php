<?php
namespace Database\Seeders;

use App\Models\Facture;
use App\Enums\EtatPaiement;
use Illuminate\Database\Seeder;

class FactureSeeder extends Seeder
{
    public function run(): void
    {
        if (Facture::count() > 0) {
            echo "Des factures existent déjà, skip des fixtures\n";
            return;
        }

        for ($i = 1; $i <= 10; $i++) {
            Facture::create([
                'numero'        => 'FAC-' . (2025000 + $i),
                'date_emission' => now()->subDays(rand(1, 90)),
                'montant'       => rand(10000, 100000),
                'etat_paiement' => EtatPaiement::NON_PAYEE,
            ]);
        }

        echo "Fixtures factures créées avec succès\n";
    }
}