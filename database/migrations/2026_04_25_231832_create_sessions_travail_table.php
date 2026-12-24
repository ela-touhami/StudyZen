<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sessions_travail', function (Blueprint $table) {
            $table->id();
            
            // Durée en minutes ex: 25 (Pomodoro)
            $table->integer('duree')->default(25);
            
            // Nombre de pomodoros complétés
            $table->integer('nb_pomodoros')->default(0);
            
            // Statut : in_progress, completed
            $table->enum('statut', ['in_progress', 'completed'])
                  ->default('in_progress');
            
            // Lié à une matière
            $table->foreignId('matiere_id')
                  ->nullable()
                  ->constrained('matieres')
                  ->onDelete('cascade');
            
            // Lié à un étudiant
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');
                  
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions_travail');
    }
};