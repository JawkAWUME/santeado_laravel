<?php

namespace Database\Seeders;

use App\Models\HistoriqueConsultation;
use App\Models\DossierMedical;
use Illuminate\Database\Seeder;

class HistoriqueConsultationSeeder extends Seeder
{
    public function run(): void
    {
        if (HistoriqueConsultation::count() > 0) {
            echo "Des historiques de consultation existent déjà, skip des fixtures\n";
            return;
        }

        echo "Création des fixtures historiques de consultation...\n";

        $dossiers = DossierMedical::all();

        if ($dossiers->isEmpty()) {
            echo "Aucun dossier médical trouvé, skip\n";
            return;
        }

        $notes = [
            'Patient en bonne santé générale. Suivi de routine.',
            'Plainte de céphalées légères. Traitement symptomatique prescrit.',
            'Contrôle post-opératoire satisfaisant.',
            'Renouvellement d\'ordonnance. Pas de changement notable.',
            'Consultation pour fièvre persistante. Bilan biologique demandé.',
        ];

        $traitements = [
            'Paracétamol 500mg - 3x/jour',
            'Amoxicilline 1g - 2x/jour pendant 7 jours',
            'Ibuprofène 400mg - 3x/jour si douleur',
            'Repos et hydratation',
            'Vitamine C 1g/jour',
        ];

        foreach ($dossiers as $i => $dossier) {
            // 2 historiques par dossier
            for ($j = 0; $j < 2; $j++) {
                HistoriqueConsultation::create([
                    'date'        => now()->subDays(($i * 15) + ($j * 7))->toDateString(),
                    'notes'       => $notes[($i + $j) % count($notes)],
                    'traitement'  => $traitements[($i + $j) % count($traitements)],
                    'dossier_id'  => $dossier->id,
                ]);
            }
        }

        echo "Fixtures historiques de consultation créées avec succès\n";
    }
}