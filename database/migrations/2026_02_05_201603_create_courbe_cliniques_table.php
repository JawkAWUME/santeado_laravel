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
        Schema::create('courbe_cliniques', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->foreignId('evolution_suivi_id')->constrained('evolution_suivis')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courbe_cliniques');
    }
};
