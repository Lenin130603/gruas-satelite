<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\VehiculosEntregadosImport;
use Maatwebsite\Excel\Facades\Excel;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB; // <-- IMPORTANTE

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
            // Iniciamos una transacción segura
            DB::transaction(function () use ($request) {
                // Limpiamos la tabla (con delete para que pueda revertirse si falla)
                \App\Models\VehiculoEntregado::query()->delete(); 
                
                // Importamos el archivo
                Excel::import(new VehiculosEntregadosImport, $request->file('archivo'));
            });

            return back()->with('success', 'Listado de entregados importado correctamente.');
        } catch (\Exception $e) {
            // Si hay un error, se deshace el borrado y te muestra el mensaje exacto
            return back()->with('error', 'Error al importar: ' . $e->getMessage());
        }
    }
}