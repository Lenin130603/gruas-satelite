<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultaAdmin extends Model
{
    protected $table = 'consultas_admin';

    protected $fillable = [
        'user_id',
        'placa_o_serial',
        'deuda_usd',
        'deuda_bs',
        'tasa_bcv',
    ];

    protected $casts = [
        'deuda_usd' => 'decimal:2',
        'deuda_bs' => 'decimal:2',
        'tasa_bcv' => 'decimal:4',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}