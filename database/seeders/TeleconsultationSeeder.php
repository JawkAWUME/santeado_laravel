<?php

namespace Database\Seeders;

use App\Models\Teleconsultation;
use App\Models\Patient;
use App\Models\ProSante;
use Illuminate\Database\Seeder;

class TeleconsultationSeeder extends Seeder
{
    public function run(): void
    {
        if (Teleconsultation::count() > 0) {
            echo "Des téléconsultations existent déjà, skip des fixtures\n";
            return;
        }

        echo "Création des fixtures téléconsultations...\n";

        $patients  = Patient::all();
        $proSantes = ProSante::all();

        if ($patients->isEmpty() || $proSantes->isEmpty()) {
            echo "Aucun patient ou professionnel de santé trouvé, skip\n";
            return;
        }

        $statuts = ['planifiée', 'en_cours', 'terminée', 'annulée'];

        for ($i = 0; $i < 20; $i++) {
            $patient  = $patients[$i % $patients->count()];
            $proSante = $proSantes[$i % $proSantes->count()];

            $heure   = 9 + ($i % 8);
            $minutes = ($i % 2 === 0) ? '00' : '30';
            $jour    = now()->addDays($i % 30);

            Teleconsultation::create([
                'patient_id'   => $patient->id,
                'pro_sante_id' => $proSante->id,
                'date_heure'   => $jour->format("Y-m-d {$heure}:{$minutes}:00"),
                'statut'       => $statuts[$i % count($statuts)],
                'lien_video'   => 'https://meet.jit.si/santeado-' . uniqid(),
                'notes'        => $i % 3 === 0 ? 'Suivi post-consultation en présentiel.' : null,
            ]);
        }

        echo "Fixtures téléconsultations créées avec succès\n";
    }
}