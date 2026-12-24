<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Examen;

class ExamenSeeder extends Seeder
{
    public function run(): void
    {
        Examen::create([
            'titre'       => 'Java Final Exam',
            'date_examen' => '2026-05-01',
            'matiere_id'  => 1,
            'user_id'     => 2
        ]);

        Examen::create([
            'titre'       => 'Database Midterm',
            'date_examen' => '2026-05-08',
            'matiere_id'  => 2,
            'user_id'     => 2
        ]);

        Examen::create([
            'titre'       => 'Math Quiz',
            'date_examen' => '2026-05-15',
            'matiere_id'  => 3,
            'user_id'     => 2
        ]);

        Examen::create([
            'titre'       => 'Web Development Project',
            'date_examen' => '2026-05-20',
            'matiere_id'  => 4,
            'user_id'     => 2
        ]);
    }
}