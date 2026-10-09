<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasas_bcv', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->unique();
            $table->decimal('tasa', 15, 4);
            $table->string('fuente')->default('manual');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasas_bcv');
    }
};