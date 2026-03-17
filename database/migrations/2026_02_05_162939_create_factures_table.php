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
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->dateTime('date_emission');
            $table->string('url_pdf')->nullable();
            $table->decimal('montant', 10, 2);
            $table->enum('etat_paiement', ['NON_PAYEE', 'EN_ATTENTE', 'PAYEE', 'ECHEC']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
