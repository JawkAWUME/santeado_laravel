<?php

namespace Database\Seeders;

use App\Models\Evaluation;
use App\Models\Patient;
use App\Models\ProSante;
use Illuminate\Database\Seeder;

class EvaluationSeeder extends Seeder
{
    public function run(): void
    {
        if (Evaluation::count() > 0) {
            echo "Des évaluations existent déjà, skip des fixtures\n";
            return;
        }

        echo "Création des fixtures évaluations...\n";

        $patients  = Patient::all();
        $proSantes = ProSante::all();

        if ($patients->isEmpty() || $proSantes->isEmpty()) {
            echo "Aucun patient ou professionnel de santé trouvé, skip\n";
            return;
        }

        $commentaires = [
            'Très bon médecin, à l\'écoute et professionnel.',
            'Consultation rapide mais efficace.',
            'Je recommande vivement ce praticien.',
            'Bon suivi, explications claires.',
            'Médecin compétent et rassurant.',
            'Prise en charge sérieuse et humaine.',
            'Attente longue mais qualité de consultation excellente.',
        ];

        foreach ($patients as $i => $patient) {
            $proSante = $proSantes[$i % $proSantes->count()];

            Evaluation::create([
                'note'         => (($i % 5) + 1), // notes de 1 à 5
                'commentaire'  => $commentaires[$i % count($commentaires)],
                'patient_id'   => $patient->id,
                'pro_sante_id' => $proSante->id,
            ]);
        }

        echo "Fixtures évaluations créées avec succès\n";
    }
}