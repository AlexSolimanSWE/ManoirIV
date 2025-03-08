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
        Schema::table('contrat', function (Blueprint $table) {
            $table->foreign(['app_id'], 'fk_app')->references(['id'])->on('appartements')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign(['cpp_id'], 'fk_cpp')->references(['id'])->on('coproprietaires')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['imm_id'], 'fk_imm')->references(['id'])->on('immeubles')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contrat', function (Blueprint $table) {
            $table->dropForeign('fk_app');
            $table->dropForeign('fk_cpp');
            $table->dropForeign('fk_imm');
        });
    }
};
