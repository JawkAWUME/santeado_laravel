<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use App\Enums\RoleUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        if (Patient::count() > 0) {
            echo "Des patients existent déjà, skip des fixtures\n";
            return;
        }

        $nomsPrenoms = [
            ['Cissé', 'Moussa'], ['Ba', 'Aissatou'], ['Diallo', 'Ibrahima'], ['Camara', 'Fatou'],
            ['Diop', 'Abdou'], ['Kane', 'Mame'], ['Touré', 'Moussa'], ['Sow', 'Mariam'],
            ['Barry', 'Amadou'], ['Fall', 'Ndeye'], ['Keita', 'Lamine'], ['Sy', 'Astou'],
            ['Konaté', 'Cheikh'], ['Coulibaly', 'Oumou'], ['Ndiaye', 'Alioune'], ['Cissé', 'Aminata'],
            ['Kouyaté', 'Ismaila'], ['Diakité', 'Bintou'], ['Doumbia', 'Seydou'], ['Traoré', 'Salimata']
        ];

        $situationsFamiliales = ['Célibataire', 'Marié(e)', 'Divorcé(e)', 'Veuf(ve)'];
        $lieuxNaissance = ['Dakar', 'Thiès', 'Saint-Louis', 'Kaolack', 'Ziguinchor'];

        $prenomsMasculins = ['Moussa', 'Ibrahima', 'Abdou', 'Amadou', 'Lamine', 'Cheikh', 'Alioune', 'Ismaila', 'Seydou'];
        $prenomsFeminins = ['Aissatou', 'Fatou', 'Mame', 'Mariam', 'Ndeye', 'Astou', 'Oumou', 'Aminata', 'Bintou', 'Salimata'];

        foreach ($nomsPrenoms as $i => $nomPrenom) {
            $nom = $nomPrenom[0];
            $prenom = $nomPrenom[1];

            $user = User::create([
                'nom' => $nom,
                'prenom' => $prenom,
                'sexe' => in_array($prenom, $prenomsMasculins) ? 'Masculin' : 
                         (in_array($prenom, $prenomsFeminins) ? 'Féminin' : 'Inconnu'),
                'email' => strtolower($prenom . '.' . $nom . '@santeado.com'),
                'mot_de_passe' => Hash::make('password123'),
                'adresse' => 'Rue ' . ($i + 1) . ', Quartier Médina',
                'numero_telephone' => '77' . str_pad(1000 + $i, 7, '0', STR_PAD_LEFT),
                'role' => RoleUser::PATIENT,
                'enabled' => true,
            ]);

            Patient::create([
                'user_id' => $user->id,
                'matricule' => 'PAT-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'lieu_naissance' => $lieuxNaissance[$i % count($lieuxNaissance)],
                'date_naissance' => now()->subYears(20 + ($i % 15))->subDays($i * 5),
                'situation_familiale' => $situationsFamiliales[$i % count($situationsFamiliales)],
                'latitude' => 14.70 + ($i * 0.01),
                'longitude' => -17.45 + ($i * 0.01),
            ]);
        }

        echo "Fixtures patients créées avec succès\n";
    }
}