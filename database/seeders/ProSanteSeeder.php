<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProSante;
use App\Enums\RoleUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProSanteSeeder extends Seeder
{
    public function run(): void
    {
        if (ProSante::count() > 0) {
            echo "Des professionnels de santé existent déjà, skip des fixtures\n";
            return;
        }

        $nomsPrenoms = [
            ['Sarr', 'Mamadou'], ['Faye', 'Khady'], ['Mbaye', 'Elhadj'], ['Gueye', 'Yacine'],
            ['Seck', 'Papa'], ['Lo', 'Aminata'], ['Ndoye', 'Alioune'], ['Niane', 'Awa'],
            ['Balde', 'Tidiane'], ['Kebe', 'Moussa'], ['Sylla', 'Nene'], ['Dia', 'Adama'],
            ['Dieng', 'Malick'], ['Niang', 'Fatou'], ['Ka', 'Serigne'], ['Sakho', 'Mame'],
            ['Ba', 'Oumar'], ['Barry', 'Soukeyna'], ['Diouf', 'Abdoulaye'], ['Fall', 'Bineta']
        ];

        $specialites = [
            'Généraliste', 'Pédiatre', 'Cardiologue', 'Gynécologue', 'Dentiste',
            'Dermatologue', 'Ophtalmologue', 'Orthopédiste', 'ORL', 'Neurologue'
        ];

        $quartiers = [
            [14.73, -17.44], [14.72, -17.47], [14.68, -17.46],
            [14.69, -17.45], [14.71, -17.44], [14.70, -17.46]
        ];

        foreach ($nomsPrenoms as $i => $nomPrenom) {
            $nom = $nomPrenom[0];
            $prenom = $nomPrenom[1];
            $specialite = $specialites[$i % count($specialites)];

            $user = User::create([
                'nom' => $nom,
                'prenom' => $prenom,
                'sexe' => ($i % 2 == 0) ? 'Masculin' : 'Féminin',
                'email' => strtolower($prenom . '.' . $nom . '@santeado.com'),
                'mot_de_passe' => Hash::make('securepass456'),
                'adresse' => 'Quartier ' . ($i % 6 + 1) . ', Dakar',
                'numero_telephone' => '78' . str_pad(2000 + $i, 7, '0', STR_PAD_LEFT),
                'role' => RoleUser::PRO_SANTE,
                'enabled' => true,
            ]);

            $quartierIndex = $i % count($quartiers);
            $baseLat = $quartiers[$quartierIndex][0];
            $baseLng = $quartiers[$quartierIndex][1];

            $offsetLat = (rand(-50, 50) / 100) * 0.01;
            $offsetLng = (rand(-50, 50) / 100) * 0.01;

            ProSante::create([
                'user_id' => $user->id,
                'specialite' => $specialite,
                'description' => 'Médecin spécialisé en ' . strtolower($specialite) . ' avec plus de ' . (3 + $i % 5) . ' ans d\'expérience.',
                'tarif' => 10000.0 + ($i * 1000),
                'latitude' => $baseLat + $offsetLat,
                'longitude' => $baseLng + $offsetLng,
            ]);
        }

        echo "Fixtures professionnels de santé créées avec succès\n";
    }
}