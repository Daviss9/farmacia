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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            // Campos del catálogo
            $table->char('sismed',5)->unique();
            $table->char('siga',12)->nullable();
            $table->string('name',255); //medicament+presentaci+concentrac
            $table->char('tipo',1)->default('M');
            $table->char('petitorio',1)->default('_');
            $table->string('ff',100);
            $table->char('estrategic',1)->default('_');
            $table->char('estvta',1)->nullable();
            $table->char('activo',1)->nullable();
            $table->timestamp('fechaupd')->useCurrent();
            $table->char('mednarcot',1)->nullable();
            $table->char('codigo_pto',1)->nullable();
            $table->char('estado',1)->nullable();
            $table->string('atrib',100)->nullable();
            //Campos de Producto
            $table->decimal('precio', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->string('barcode')->nullable();
            $table->string('sku')->nullable();
            $table->string('descripcion',255)->nullable();
            //Relaciones
            $table->foreignId('categoria_id')->constrained()->onDelete('cascade');
            $table->foreignId('sub_familia_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
