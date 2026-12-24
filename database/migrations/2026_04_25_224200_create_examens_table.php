<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examens', function (Blueprint $table) {

            // ✅ Clé primaire auto-incrémentée
            $table->id();

            // ✅ Titre de l'examen
            // ex: "Examen Final Java", "Partiel Maths"
            $table->string('titre');

            // ✅ Date de l'examen
            // ex: 2025-05-20
            $table->date('date_examen');

            // ✅ Clé étrangère → lié à la table matieres
            // Si la matière est supprimée → l'examen est supprimé aussi
            $table->foreignId('matiere_id')
                  ->constrained('matieres')
                  ->onDelete('cascade');

            // ✅ Clé étrangère → lié à l'étudiant
            // Chaque examen appartient à un étudiant
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // ✅ created_at + updated_at automatiques
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examens');
    }
};