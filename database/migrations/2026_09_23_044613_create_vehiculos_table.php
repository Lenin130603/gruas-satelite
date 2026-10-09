<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();
            $table->integer('numero_registro')->nullable();
            $table->string('placa')->nullable()->index();
            $table->string('serial_carroceria')->nullable()->index();
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();
            $table->integer('anio')->nullable();
            $table->string('clase')->nullable();
            $table->string('color')->nullable();
            $table->dateTime('ingreso')->nullable();
            $table->text('motivo')->nullable();
            $table->text('a_orden_de')->nullable();
            $table->string('expediente')->nullable();
            $table->decimal('diario_usd', 10, 2)->default(0);
            $table->string('estado_publico')->default('Depositado');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};