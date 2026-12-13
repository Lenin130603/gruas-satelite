<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehiculoEntregado extends Model
{
    protected $table = 'vehiculo_entregados';

    // AQUÍ ESTÁ EL ARREGLO COMPLETO QUE PERMITE GUARDAR LOS DATOS
       protected $fillable = [
        'numero_registro',
        'placa',
        'serial_carroceria',
        'marca',
        'modelo',
        'anio',
        'color',
        'ingreso',
        'salida',          // <-- VERIFICA QUE ESTÉ
        'quien_entrega',   // <-- VERIFICA QUE ESTÉ
        'quien_retira',    // <-- VERIFICA QUE ESTÉ
        'cedula',          // <-- VERIFICA QUE ESTÉ
        'motivo',
        'a_orden_de',
        'expediente',
        'estado_publico',
    ];

    protected $casts = [
        'ingreso' => 'datetime',
        'anio' => 'integer',
    ];
}