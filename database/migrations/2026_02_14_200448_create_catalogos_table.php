<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('catalogos', function (Blueprint $table) {
            $table->id();
            $table->char('codigo_med',5)->unique();
            $table->string('medicament',255);
            $table->string('presentaci',200);
            $table->string('concentrac',200);
            $table->char('tipo',1)->default('M');
            $table->char('petitorio',1)->default('_');
            $table->string('ff',100);
            $table->char('estrategic',1)->default('_');
            $table->char('estvta',1)->nullable();
            $table->char('factper',1)->nullable();
            $table->char('trazad_nac',1)->nullable();
            $table->char('razad_loc',1)->nullable();
            $table->char('ps',1)->nullable();
            $table->char('cs',1)->nullable();
            $table->char('hi',1)->nullable();
            $table->char('activo',1)->nullable();
            $table->timestamp('fechaupd')->nullable();
            $table->char('mednarcot',1)->nullable();
            $table->char('codigo_pto',1)->nullable();
            $table->char('codigo_sig',12)->nullable();
            $table->char('estado',1)->nullable();
            $table->string('atrib',100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalogos');
    }
};
