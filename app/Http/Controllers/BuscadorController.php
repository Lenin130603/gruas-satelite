<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use App\Models\Documento;
use App\Models\TasaBcv;
use App\Models\Vehiculo;
use App\Models\VehiculoEntregado; // <-- NUEVO MODELO
use Illuminate\Http\Request;
use Inertia\Inertia;

class BuscadorController extends Controller
{
    public function index()
    {
        $documentos = Documento::orderBy('fecha_publicacion', 'desc')->get();

        // 1. Lista de DEPOSITADOS (Añadido 'expediente')
        $depositados = Vehiculo::select(
            'numero_registro', 
            'placa', 
            'serial_carroceria', 
            'marca', 
            'modelo', 
            'anio', 
            'ingreso', 
            'color', 
            'estado_publico', 
            'motivo', 
            'a_orden_de',
            'expediente' // <-- AÑADIDO
        )
        ->orderBy('numero_registro', 'asc')
        ->paginate(50, ['*'], 'page_depositados'); // Paginación independiente

        $depositados->getCollection()->transform(function ($v) {
            $v->ingreso_formateado = $v->ingreso ? $v->ingreso->format('d/m/Y') : null;
            return $v;
        });

        // 2. Lista de ENTREGADOS (Nueva)
        $entregados = VehiculoEntregado::select(
            'numero_registro', 
            'placa', 
            'serial_carroceria', 
            'marca', 
            'modelo', 
            'anio', 
            'ingreso', 
            'color', 
            'estado_publico', 
            'motivo', 
            'a_orden_de',
            'expediente' // <-- AÑADIDO
        )
        ->orderBy('numero_registro', 'asc')
        ->paginate(50, ['*'], 'page_entregados'); // Paginación independiente

        $entregados->getCollection()->transform(function ($v) {
            $v->ingreso_formateado = $v->ingreso ? $v->ingreso->format('d/m/Y') : null;
            return $v;
        });

        return Inertia::render('Buscador/Index', [
            'whatsapp' => Configuracion::obtener('whatsapp_fijo', ''),
            'tasaBcv' => TasaBcv::actual()?->tasa ?? 0,
            'documentos' => $documentos,
            'vehiculos' => $depositados, // Mantenemos el nombre 'vehiculos' para depositados
            'entregados' => $entregados, // Nueva prop
        ]);
    }

    public function buscar(Request $request)
    {
        $request->validate([
            'termino' => 'required|string|min:3|max:50',
        ]);

        $termino = $request->input('termino');
        $vehiculo = Vehiculo::buscar($termino);

        if (! $vehiculo) {
            return back()->with('error', 'No se encontró registro con los datos suministrados.');
        }

        $whatsapp = Configuracion::obtener('whatsapp_fijo', '');
        $mensajeWhatsapp = urlencode(
            "Hola, quiero consultar el vehículo con placa " . ($vehiculo->placa ?? 'S/PLACAS') . " " .
            "(serial: {$vehiculo->serial_carroceria}). " .
            "Agradezco me indiquen el monto total a pagar."
        );
        $linkWhatsapp = $whatsapp ? "https://wa.me/{$whatsapp}?text={$mensajeWhatsapp}" : null;

        return Inertia::render('Buscador/Resultado', [
            'vehiculo' => [
                'numero_registro' => $vehiculo->numero_registro,
                'placa' => $vehiculo->placa ?? 'S/PLACAS',
                'serial_carroceria' => $vehiculo->serial_carroceria,
                'marca' => $vehiculo->marca,
                'modelo' => $vehiculo->modelo,
                'anio' => $vehiculo->anio,
                'clase' => $vehiculo->clase,
                'color' => $vehiculo->color,
                'ingreso' => $vehiculo->ingreso?->format('d/m/Y'),
                'estado_publico' => $vehiculo->estado_publico,
                'motivo' => $vehiculo->motivo,
                'a_orden_de' => $vehiculo->a_orden_de,
                'expediente' => $vehiculo->expediente, // <-- AÑADIDO
            ],
            'whatsapp' => $whatsapp,
            'linkWhatsapp' => $linkWhatsapp,
        ]);
    }
}