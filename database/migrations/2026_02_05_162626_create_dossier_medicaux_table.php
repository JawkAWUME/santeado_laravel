<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
      // database/migrations/xxxx_xx_xx_xxxxxx_create_dossier_medicaux_table.php
        Schema::create('dossier_medicaux', function (Blueprint $table) {
            $table->id();
            $table->text('resume')->nullable();
            $table->date('date');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('pro_sante_id')->constrained('pro_santes')->onDelete('cascade');
            $table->string('couverture_sociale')->nullable();
            $table->string('personne_urgence')->nullable();
            $table->string('tel_personne_urgence')->nullable();
            
            // JSON columns for embeddables
            $table->json('antecedents')->nullable();
            $table->json('examen_clinique')->nullable();
            $table->json('examens_complementaires')->nullable();
            $table->json('diagnostic_medical')->nullable();
            $table->json('traitements')->nullable();
            
                // Remplace les deux lignes foreignId par de simples colonnes nullables
        $table->unsignedBigInteger('evolution_suivi_id')->nullable();
        $table->unsignedBigInteger('correspondances_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dossier_medicaux');
    }
};
