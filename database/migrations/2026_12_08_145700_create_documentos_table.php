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
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo'); // El nombre del documento (ej: "Auto de Medidas Cautelares")
            $table->string('ruta_pdf'); // La ruta donde se guarda el archivo (ej: "documentos/auto.pdf")
            $table->date('fecha_publicacion'); // La fecha que se mostrará en la tarjeta
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};