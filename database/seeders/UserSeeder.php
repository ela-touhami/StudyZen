<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Créer un compte Admin
        User::create([
            'name'     => 'Admin StudyZen',
            'email'    => 'admin@studyzen.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin'
        ]);

        // ✅ Créer des comptes Étudiants
        User::create([
            'name'     => 'Ahmed Ben Ali',
            'email'    => 'ahmed@studyzen.com',
            'password' => Hash::make('password'),
            'role'     => 'etudiant'
        ]);

        User::create([
            'name'     => 'Sarra Trabelsi',
            'email'    => 'sarra@studyzen.com',
            'password' => Hash::make('password'),
            'role'     => 'etudiant'
        ]);

        User::create([
            'name'     => 'Mohamed Karim',
            'email'    => 'mohamed@studyzen.com',
            'password' => Hash::make('password'),
            'role'     => 'etudiant'
        ]);
    }
}