<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    protected $table = 'vehiculos';

    protected $fillable = [
        'numero_registro',
        'placa',
        'serial_carroceria',
        'marca',
        'modelo',
        'anio',
        'clase',
        'color',
        'ingreso',
        'motivo',
        'a_orden_de',
        'expediente',
        'diario_usd',
        'estado_publico',
    ];

    protected $casts = [
        'ingreso' => 'datetime',
        'diario_usd' => 'decimal:2',
        'anio' => 'integer',
    ];

    /**
     * Calcula los días transcurridos desde el ingreso hasta hoy.
     */
    public function getDiasTranscurridosAttribute(): int
    {
        if (! $this->ingreso) {
            return 0;
        }

        return $this->ingreso->startOfDay()->diffInDays(now()->startOfDay());
    }

    /**
     * Calcula la deuda total en USD.
     */
    public function getDeudaUsdAttribute(): float
    {
        return round($this->dias_transcurridos * (float) $this->diario_usd, 2);
    }

    /**
     * Busca por placa o serial, normalizando el texto.
     */
    public static function buscar(string $termino): ?self
    {
        $termino = strtoupper(trim($termino));
        $terminoLimpio = str_replace([' ', '-'], '', $termino);

        return static::where(function ($query) use ($termino, $terminoLimpio) {
            $query->where('placa', $termino)
                ->orWhere('placa', $terminoLimpio)
                ->orWhere('serial_carroceria', $termino)
                ->orWhere('serial_carroceria', $terminoLimpio);
        })->first();
    }
}