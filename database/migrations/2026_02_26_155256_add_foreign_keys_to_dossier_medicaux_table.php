<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dossier_medicaux', function (Blueprint $table) {
            $table->foreign('evolution_suivi_id')
                  ->references('id')->on('evolution_suivis')
                  ->onDelete('set null');
            $table->foreign('correspondances_id')
                  ->references('id')->on('correspondance_medicales')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('dossier_medicaux', function (Blueprint $table) {
            $table->dropForeign(['evolution_suivi_id']);
            $table->dropForeign(['correspondances_id']);
        });
    }
};