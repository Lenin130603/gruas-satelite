<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DocumentoController extends Controller
{
    // Este método servirá para listar los documentos (útil si luego haces un panel de admin)
    public function index()
    {
        $documentos = Documento::orderBy('fecha_publicacion', 'desc')->get();
        
        return response()->json($documentos);
    }
}