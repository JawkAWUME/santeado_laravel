<?php

namespace Database\Seeders;

use App\Enums\TypeDocumentAnnexe;
use App\Models\FichierMedical;
use App\Models\DossierMedical;
use Illuminate\Database\Seeder;

class FichierMedicalSeeder extends Seeder
{
    public function run(): void
    {
        if (FichierMedical::count() > 0) {
            echo "Des fichiers médicaux existent déjà, skip des fixtures\n";
            return;
        }

        echo "Création des fixtures fichiers médicaux...\n";

        $dossiers = DossierMedical::all();

        if ($dossiers->isEmpty()) {
            echo "Aucun dossier médical trouvé, skip\n";
            return;
        }

        $types = TypeDocumentAnnexe::cases();

        foreach ($dossiers as $i => $dossier) {
            $type = $types[$i % count($types)];

            FichierMedical::create([
                'nom_fichier'   => $type->value . '_dossier_' . $dossier->id . '.pdf',
                'type_mime'     => 'application/pdf',
                'chemin_acces'  => 'fichiers/' . strtolower($type->value) . '/dossier_' . $dossier->id . '.pdf',
                'date_ajout'    => now()->subDays($i * 3),
                'type_document' => $type,
                'dossier_id'    => $dossier->id,
            ]);
        }

        echo "Fixtures fichiers médicaux créées avec succès\n";
    }
}