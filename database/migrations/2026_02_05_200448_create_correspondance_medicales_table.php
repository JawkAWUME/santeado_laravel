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
        Schema::create('correspondance_medicales', function (Blueprint $table) {
            $table->id();
            $table->date('date_redaction');
            $table->foreignId('auteur_id')->constrained('pro_santes')->onDelete('cascade');
            $table->foreignId('destinataire_id')->constrained('pro_santes')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->string('type'); // hospitalisation, operatoire, lettre
            $table->json('details');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('correspondance_medicales');
    }
};
