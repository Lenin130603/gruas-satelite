<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use HasFactory;

    // Aquí le decimos a Laravel qué campos se pueden llenar masivamente
    protected $fillable = [
        'titulo',
        'ruta_pdf',
        'fecha_publicacion',
    ];
}