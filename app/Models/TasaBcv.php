<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TasaBcv extends Model
{
    protected $table = 'tasas_bcv';

    protected $fillable = [
        'fecha',
        'tasa',
        'fuente',
    ];

    protected $casts = [
        'fecha' => 'date',
        'tasa' => 'decimal:4',
    ];

    /**
     * Obtiene la tasa del día o la más reciente disponible.
     */
    public static function actual(): ?self
    {
        return static::whereDate('fecha', today())->first()
            ?? static::orderByDesc('fecha')->first();
    }
}