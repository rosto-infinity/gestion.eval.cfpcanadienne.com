<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Module;
use App\Models\Specialite;
use App\Models\AnneeAcademique;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       // Année académique 2025-2026
        $annee = AnneeAcademique::create([
            'libelle' => '2025-2026',
            'date_debut' => '2025-09-01',
            'date_fin' => '2026-06-30',
            'is_active' => true,
        ]);

        // Spécialités
        $informatique = Specialite::create([
            'code' => 'INFO',
            'intitule' => 'Informatique et Réseaux',
            'description' => 'Formation en développement logiciel et administration réseaux',
        ]);

        $genieCivil = Specialite::create([
            'code' => 'GC',
            'intitule' => 'Génie Civil',
            'description' => 'Formation en construction et travaux publics',
        ]);

        $electrique = Specialite::create([
            'code' => 'ELEC',
            'intitule' => 'Génie Électrique',
            'description' => 'Formation en électronique et systèmes électriques',
        ]);

        // Modules Semestre 1
        Module::create(['code' => 'M1', 'intitule' => 'Algorithmique et Structures de Données', 'coefficient' => 2.0, 'ordre' => 1]);
        Module::create(['code' => 'M2', 'intitule' => 'Bases de Données Relationnelles', 'coefficient' => 2.0, 'ordre' => 2]);
        Module::create(['code' => 'M3', 'intitule' => 'Réseaux Informatiques I', 'coefficient' => 1.5, 'ordre' => 3]);
        Module::create(['code' => 'M4', 'intitule' => 'Programmation Web Front-End', 'coefficient' => 2.0, 'ordre' => 4]);
        Module::create(['code' => 'M5', 'intitule' => 'Systèmes d\'Exploitation', 'coefficient' => 1.5, 'ordre' => 5]);

        // Modules Semestre 2
        Module::create(['code' => 'M6', 'intitule' => 'Programmation Orientée Objet Avancée', 'coefficient' => 2.0, 'ordre' => 6]);
        Module::create(['code' => 'M7', 'intitule' => 'Sécurité Informatique', 'coefficient' => 1.5, 'ordre' => 7]);
        Module::create(['code' => 'M8', 'intitule' => 'Cloud Computing et DevOps', 'coefficient' => 2.0, 'ordre' => 8]);
        Module::create(['code' => 'M9', 'intitule' => 'Intelligence Artificielle', 'coefficient' => 2.0, 'ordre' => 9]);
        Module::create(['code' => 'M10', 'intitule' => 'Projet de Fin d\'Études', 'coefficient' => 3.0, 'ordre' => 10]);

        // Utilisateur Admin
        User::create([
            'matricule' => 'ADMIN001',
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'specialite_id' => $informatique->id,
            'annee_academique_id' => $annee->id,
        ]);

        // Étudiants de test - Informatique
        User::factory(20)->create([
            'specialite_id' => $informatique->id,
            'annee_academique_id' => $annee->id,
        ]);

        // Étudiants de test - Génie Civil
        User::factory(15)->create([
            'specialite_id' => $genieCivil->id,
            'annee_academique_id' => $annee->id,
        ]);

        // Étudiants de test - Génie Électrique
        User::factory(12)->create([
            'specialite_id' => $electrique->id,
            'annee_academique_id' => $annee->id,
        ]);

        $this->command->info('✅ Base de données initialisée avec succès!');
        $this->command->info('📧 Email admin: admin@example.com');
        $this->command->info('🔑 Mot de passe: password');
    
    }
}
