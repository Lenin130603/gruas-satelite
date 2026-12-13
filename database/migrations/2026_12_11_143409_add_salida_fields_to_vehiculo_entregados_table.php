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
        Schema::table('vehiculo_entregados', function (Blueprint $table) {
            // Añadimos las nuevas columnas después de la columna 'ingreso'
            $table->dateTime('salida')->nullable()->after('ingreso');
            $table->string('quien_entrega')->nullable()->after('salida');
            $table->string('quien_retira')->nullable()->after('quien_entrega');
            $table->string('cedula')->nullable()->after('quien_retira');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehiculo_entregados', function (Blueprint $table) {
            // Si hacemos rollback, eliminamos las columnas
            $table->dropColumn(['salida', 'quien_entrega', 'quien_retira', 'cedula']);
        });
    }
};