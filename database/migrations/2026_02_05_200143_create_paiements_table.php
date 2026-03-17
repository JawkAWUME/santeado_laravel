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
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->decimal('montant', 10, 2);
            $table->dateTime('date_paiement');
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('professionnel_id')->constrained('pro_santes')->onDelete('cascade');
            $table->foreignId('facture_id')->nullable()->constrained()->nullOnDelete();
            $table->string('methode');
            $table->string('statut');
            $table->string('transaction_id')->nullable();
            $table->string('qr_code_url')->nullable();
            $table->string('reference')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
