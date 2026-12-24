<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = 5;

        // Création des matières
        $maths = \App\Models\Matiere::create([
            'nom' => 'Mathématiques',
            'difficulte' => 3,
            'heures_necessaires' => 20,
            'progression' => 10,
            'couleur' => '#E74C3C',
            'user_id' => $userId
        ]);

        $info = \App\Models\Matiere::create([
            'nom' => 'Programmation Java',
            'difficulte' => 2,
            'heures_necessaires' => 15,
            'progression' => 45,
            'couleur' => '#4A90D9',
            'user_id' => $userId
        ]);

        $physique = \App\Models\Matiere::create([
            'nom' => 'Physique Quantique',
            'difficulte' => 3,
            'heures_necessaires' => 30,
            'progression' => 5,
            'couleur' => '#9B59B6',
            'user_id' => $userId
        ]);

        // Création des examens
        \App\Models\Examen::create([
            'titre' => 'Examen Final - Algèbre Linéaire',
            'date_examen' => now()->addDays(15),
            'matiere_id' => $maths->id,
            'user_id' => $userId
        ]);

        \App\Models\Examen::create([
            'titre' => 'Projet Java (POO)',
            'date_examen' => now()->addDays(7),
            'matiere_id' => $info->id,
            'user_id' => $userId
        ]);

        \App\Models\Examen::create([
            'titre' => 'Contrôle Continu - Mécanique',
            'date_examen' => now()->addDays(2),
            'matiere_id' => $physique->id,
            'user_id' => $userId
        ]);
    }
}
