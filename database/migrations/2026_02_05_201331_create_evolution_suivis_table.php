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
        Schema::create('evolution_suivis', function (Blueprint $table) {
            $table->id();
            $table->json('notes_evolution')->nullable();
            $table->json('consultations_suivi')->nullable();
            $table->foreignId('dossier_medical_id')->constrained('dossier_medicaux')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evolution_suivis');
    }
};
