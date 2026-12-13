<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehiculoEntregado extends Model
{
    protected $table = 'vehiculo_entregados';

    protected $fillable = [
        'numero_registro',
        'placa',
        'serial_carroceria',
        'marca',
        'modelo',
        'anio',
        'color',
        'ingreso',
        'salida',          // <-- Verifica que esté aquí
        'quien_entrega',   
        'quien_retira',    
        'cedula',          
        'motivo',
        'a_orden_de',
        'expediente',
        'estado_publico',
    ];

    protected $casts = [
        'ingreso' => 'datetime',
        'salida' => 'datetime', // <-- ¡ESTA ES LA LÍNEA QUE FALTABA!
        'anio' => 'integer',
    ];
}