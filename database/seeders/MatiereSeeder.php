<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Matiere;

class MatiereSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Matières pour Ahmed (user_id = 2)
        Matiere::create([
            'nom'                => 'Java Programming',
            'difficulte'         => 5,
            'heures_necessaires' => 40,
            'progression'        => 80,
            'couleur'            => '#4A90D9',
            'user_id'            => 2
        ]);

        Matiere::create([
            'nom'                => 'Database Systems',
            'difficulte'         => 4,
            'heures_necessaires' => 35,
            'progression'        => 50,
            'couleur'            => '#E74C3C',
            'user_id'            => 2
        ]);

        Matiere::create([
            'nom'                => 'Mathematics',
            'difficulte'         => 3,
            'heures_necessaires' => 30,
            'progression'        => 30,
            'couleur'            => '#27AE60',
            'user_id'            => 2
        ]);

        Matiere::create([
            'nom'                => 'Web Development',
            'difficulte'         => 2,
            'heures_necessaires' => 25,
            'progression'        => 65,
            'couleur'            => '#F39C12',
            'user_id'            => 2
        ]);
    }
}