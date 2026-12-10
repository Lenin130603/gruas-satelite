<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\VehiculosEntregadosImport;
use Maatwebsite\Excel\Facades\Excel;
use Inertia\Inertia;

class ImportarEntregadosController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/ImportarEntregados');
    }

    public function store(Request $request)
    {
        $request->validate([
            'archivo' => 'required|mimes:xlsx,xls,csv|max:10240', // Máximo 10MB
        ]);

        try {
            // Limpiamos la tabla antes de importar para no duplicar
            \App\Models\VehiculoEntregado::truncate(); 
            
            Excel::import(new VehiculosEntregadosImport, $request->file('archivo'));

            return back()->with('success', 'Listado de entregados importado correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al importar: ' . $e->getMessage());
        }
    }
}