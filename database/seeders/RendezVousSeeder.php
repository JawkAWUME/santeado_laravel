<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\ProSante;
use App\Models\RendezVous;
use Illuminate\Database\Seeder;

class RendezVousSeeder extends Seeder
{
    public function run(): void
    {
        if (RendezVous::count() > 0) {
            echo "Des rendez-vous existent déjà, skip des fixtures\n";
            return;
        }

        echo "Création des fixtures rendez-vous...\n";

        $patients   = Patient::all();
        $proSantes  = ProSante::all();

        if ($patients->isEmpty() || $proSantes->isEmpty()) {
            echo "Aucun patient ou professionnel de santé trouvé, skip des fixtures rendez-vous\n";
            return;
        }

        $statuts = ['planifié', 'confirmé', 'annulé', 'terminé'];

        // 40 rendez-vous répartis sur les 60 prochains jours
        for ($i = 0; $i < 40; $i++) {
            $patient  = $patients[$i % $patients->count()];
            $proSante = $proSantes[$i % $proSantes->count()];

            // Créneaux horaires réalistes (8h–17h, tranches de 30 min)
            $heure   = 8 + intdiv($i % 20, 2);
            $minutes = ($i % 2 === 0) ? '00' : '30';
            $jour    = now()->addDays($i % 60);

            RendezVous::create([
                'date_heure'   => $jour->format("Y-m-d {$heure}:{$minutes}:00"),
                'statut'       => $statuts[$i % count($statuts)],
                'patient_id'   => $patient->id,
                'pro_sante_id' => $proSante->id,
            ]);
        }

        echo "Fixtures rendez-vous créées avec succès\n";
    }
}