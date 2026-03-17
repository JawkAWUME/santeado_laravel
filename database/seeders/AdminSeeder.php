<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Enums\RoleUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (Admin::count() > 0) {
            echo "Des administrateurs existent déjà, skip des fixtures\n";
            return;
        }

        echo "Création des fixtures administrateurs...\n";

        // Admin principal
        $adminPrincipalUser = User::create([
            'nom' => 'Admin',
            'prenom' => 'System',
            'sexe' => 'Masculin',
            'email' => 'admin@santeado.com',
            'mot_de_passe' => Hash::make('admin123'),
            'adresse' => 'Siège Social, Dakar Plateau',
            'numero_telephone' => '771234567',
            'role' => RoleUser::ADMIN,
            'enabled' => true,
        ]);

        Admin::create([
            'user_id' => $adminPrincipalUser->id,
            'niveau_acces' => 'COMPLET',
            'est_super_admin' => true,
            'departement' => 'Direction Générale',
        ]);

        // Admin technique
        $adminTechniqueUser = User::create([
            'nom' => 'Technique',
            'prenom' => 'IT',
            'sexe' => 'Masculin',
            'email' => 'tech@santeado.com',
            'mot_de_passe' => Hash::make('tech123'),
            'adresse' => 'Service IT, Dakar',
            'numero_telephone' => '772345678',
            'role' => RoleUser::ADMIN,
            'enabled' => true,
        ]);

        Admin::create([
            'user_id' => $adminTechniqueUser->id,
            'niveau_acces' => 'COMPLET',
            'est_super_admin' => false,
            'departement' => 'Informatique',
        ]);

        // Admin médical
        $adminMedicalUser = User::create([
            'nom' => 'Medical',
            'prenom' => 'Coord',
            'sexe' => 'Féminin',
            'email' => 'medical@santeado.com',
            'mot_de_passe' => Hash::make('med123'),
            'adresse' => 'Service Médical, Dakar',
            'numero_telephone' => '773456789',
            'role' => RoleUser::ADMIN,
            'enabled' => true,
        ]);

        Admin::create([
            'user_id' => $adminMedicalUser->id,
            'niveau_acces' => 'LIMITE',
            'est_super_admin' => false,
            'departement' => 'Médical',
        ]);

        echo "Fixtures administrateurs créées avec succès\n";
    }
}