<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// AJOUTE CES DEUX LIGNES POUR IMPORTER LES MODÈLES :
use App\Models\User;
use Spatie\Permission\Models\Role;

class RolesAndUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création des rôles via Spatie
        $responsable = Role::create(['name' => 'Responsable IT']);
        $technicien  = Role::create(['name' => 'Technicien']);
        Role::create(['name' => 'Auditeur']);

        // Création de l'administrateur
        $admin = User::create([
            'name'     => 'Chris Admin',
            'email'    => 'admin@afriland-it.com',
            'password' => bcrypt('admin1234'),
        ]);
        $admin->assignRole($responsable); // Utilise directement l'objet de rôle créé plus haut

        // Création du technicien
        $tech = User::create([
            'name'     => 'Chris Tech',
            'email'    => 'tech@afriland-it.com',
            'password' => bcrypt('tech1234'),
        ]);
        $tech->assignRole($technicien); // Utilise directement l'objet de rôle créé plus haut
    }
}
