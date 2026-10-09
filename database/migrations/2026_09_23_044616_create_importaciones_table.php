<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('importaciones', function (Blueprint $table) {
            $table->id();
            $table->string('archivo');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('total_registros')->default(0);
            $table->integer('total_errores')->default(0);
            $table->string('estado')->default('completado');
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('importaciones');
    }
};