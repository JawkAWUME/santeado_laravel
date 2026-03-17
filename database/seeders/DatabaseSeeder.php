<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            PatientSeeder::class,
            ProSanteSeeder::class,
            RendezVousSeeder::class,
            DossierMedicalSeeder::class,
            FactureSeeder::class,
            // HistoriqueConsultationSeeder::class,
            PaiementSeeder::class,
            TeleconsultationSeeder::class,
            EvaluationSeeder::class,
            // FichierMedicalSeeder::class,
        ]);
    }
}