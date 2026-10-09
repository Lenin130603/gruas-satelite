<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuracion';

    protected $fillable = [
        'clave',
        'valor',
    ];

    /**
     * Obtiene un valor de configuración por su clave.
     */
    public static function obtener(string $clave, $default = null)
    {
        return static::where('clave', $clave)->value('valor') ?? $default;
    }

    /**
     * Establece un valor de configuración.
     */
    public static function establecer(string $clave, $valor): void
    {
        static::updateOrCreate(
            ['clave' => $clave],
            ['valor' => $valor]
        );
    }
}