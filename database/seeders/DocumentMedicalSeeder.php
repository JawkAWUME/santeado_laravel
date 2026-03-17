<?php

namespace Database\Seeders;

use App\Models\DocumentMedical;
use App\Models\DossierMedical;
use Illuminate\Database\Seeder;

class DocumentMedicalSeeder extends Seeder
{
    public function run(): void
    {
        if (DocumentMedical::count() > 0) {
            echo "Des documents médicaux existent déjà, skip des fixtures\n";
            return;
        }

        echo "Création des fixtures documents médicaux...\n";

        $dossiers = DossierMedical::all();

        if ($dossiers->isEmpty()) {
            echo "Aucun dossier médical trouvé, skip\n";
            return;
        }

        $typesDoc = [
            ['nom' => 'Ordonnance', 'url' => 'documents/ordonnance'],
            ['nom' => 'Résultats analyse', 'url' => 'documents/analyse'],
            ['nom' => 'Compte-rendu', 'url' => 'documents/compte_rendu'],
        ];

        foreach ($dossiers as $i => $dossier) {
            $typeDoc = $typesDoc[$i % count($typesDoc)];

            DocumentMedical::create([
                'nom'          => $typeDoc['nom'] . ' - ' . now()->subDays($i * 5)->format('d/m/Y'),
                'url_stockage' => $typeDoc['url'] . '_' . $dossier->id . '.pdf',
                'dossier_id'   => $dossier->id,
            ]);
        }

        echo "Fixtures documents médicaux créées avec succès\n";
    }
}