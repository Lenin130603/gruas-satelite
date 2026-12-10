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
        Schema::create('vehiculo_entregados', function (Blueprint $table) {
            $table->id();
            $table->integer('numero_registro')->nullable();
            $table->string('placa')->nullable();
            $table->string('serial_carroceria')->nullable();
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();
            $table->integer('anio')->nullable();
            $table->string('color')->nullable();
            $table->dateTime('ingreso')->nullable();
            $table->string('motivo')->nullable();
            $table->string('a_orden_de')->nullable();
            $table->string('expediente')->nullable(); // Columna para el número de expediente
            $table->string('estado_publico')->default('Entregado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculo_entregados');
    }
};