<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Ordre important !
        // Users d'abord → ensuite Matières → ensuite Examens
        $this->call([
            UserSeeder::class,
            MatiereSeeder::class,
            ExamenSeeder::class,
        ]);
    }
}