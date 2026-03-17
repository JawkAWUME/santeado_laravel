<?php

namespace Database\Seeders;

use App\Models\DossierMedical;
use App\Models\Patient;
use App\Models\ProSante;
use Illuminate\Database\Seeder;

class DossierMedicalSeeder extends Seeder
{
    public function run(): void
    {
        if (DossierMedical::count() > 0) {
            echo "Des dossiers médicaux existent déjà, skip des fixtures\n";
            return;
        }

        echo "Création des fixtures dossiers médicaux...\n";

        $patients  = Patient::all();
        $proSantes = ProSante::all();

        if ($patients->isEmpty() || $proSantes->isEmpty()) {
            echo "Aucun patient ou professionnel de santé trouvé, skip\n";
            return;
        }

        $couvertures = ['IPRES', 'CSS', 'Mutuelle', null];

        foreach ($patients as $i => $patient) {
            $proSante = $proSantes[$i % $proSantes->count()];

            DossierMedical::create([
                'resume'               => 'Dossier médical du patient ' . $patient->matricule,
                'date'                 => now()->subDays($i * 10)->toDateString(),
                'patient_id'           => $patient->id,
                'pro_sante_id'         => $proSante->id,
                'couverture_sociale'   => $couvertures[$i % count($couvertures)],
                'personne_urgence'     => 'Contact Urgence ' . ($i + 1),
                'tel_personne_urgence' => '76' . str_pad(3000 + $i, 7, '0', STR_PAD_LEFT),
                'antecedents'          => json_encode([
                    'medicaux'      => $i % 2 === 0 ? ['Hypertension', 'Diabète type 2'] : ['Asthme'],
                    'chirurgicaux'  => $i % 3 === 0 ? ['Appendicectomie'] : [],
                    'familiaux'     => ['Diabète', 'Hypertension'],
                    'allergies'     => $i % 4 === 0 ? ['Pénicilline'] : [],
                ]),
                'examen_clinique'      => json_encode([
                    'poids'          => 60 + ($i * 2),
                    'taille'         => 165 + ($i % 20),
                    'tension'        => '12/8',
                    'temperature'    => 37.0 + ($i % 3) * 0.2,
                    'frequence_card' => 70 + ($i % 10),
                ]),
                'examens_complementaires' => json_encode([
                    'biologie' => ['NFS', 'Glycémie'],
                    'imagerie' => $i % 2 === 0 ? ['Radiographie thoracique'] : [],
                ]),
                'diagnostic_medical'   => json_encode([
                    'principal'    => 'Consultation de routine',
                    'secondaires'  => [],
                ]),
                'traitements'          => json_encode([
                    ['medicament' => 'Paracétamol 500mg', 'posologie' => '3x/jour', 'duree' => '7 jours'],
                ]),
            ]);
        }

        echo "Fixtures dossiers médicaux créées avec succès\n";
    }
}