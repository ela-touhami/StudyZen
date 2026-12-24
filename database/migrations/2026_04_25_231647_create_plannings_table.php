<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plannings', function (Blueprint $table) {
            $table->id();
            
            // Jour de la semaine ex: "Lundi", "Mardi"
            $table->string('jour');
            
            // Durée en heures ex: 2
            $table->integer('duree');
            
            // Statut : pending, completed
            $table->enum('statut', ['pending', 'completed'])
                  ->default('pending');
            
            // Priorité : urgent, normal, calm
            $table->enum('priorite', ['urgent', 'normal', 'calm'])
                  ->default('normal');
            
            // Lié à une matière
            $table->foreignId('matiere_id')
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
        Schema::dropIfExists('plannings');
    }
};