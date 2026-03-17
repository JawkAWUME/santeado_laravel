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
        Schema::create('mesure_cliniques', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->decimal('valeur', 8, 2);
            $table->foreignId('courbe_clinique_id')->constrained('courbe_cliniques')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mesure_cliniques');
    }
};
