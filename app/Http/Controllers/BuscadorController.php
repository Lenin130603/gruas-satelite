<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use App\Models\Documento;
use App\Models\TasaBcv;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BuscadorController extends Controller
{
    public function index()
    {
        $documentos = Documento::orderBy('fecha_publicacion', 'desc')->get();

        // AÑADIDO: numero_registro y orden ascendente (del más antiguo al más nuevo)
        $vehiculos = Vehiculo::select(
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
            'a_orden_de'
        )
        ->orderBy('numero_registro', 'asc') // <-- Orden ascendente
        ->paginate(50);

        // Formatear la fecha de ingreso para que Vue la muestre bonita (dd/mm/yyyy)
        $vehiculos->getCollection()->transform(function ($vehiculo) {
            $vehiculo->ingreso_formateado = $vehiculo->ingreso ? $vehiculo->ingreso->format('d/m/Y') : null;
            return $vehiculo;
        });

        return Inertia::render('Buscador/Index', [
            'whatsapp' => Configuracion::obtener('whatsapp_fijo', ''),
            'tasaBcv' => TasaBcv::actual()?->tasa ?? 0,
            'documentos' => $documentos,
            'vehiculos' => $vehiculos,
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
                'numero_registro' => $vehiculo->numero_registro, // Añadido por si lo quieres usar en el resultado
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
            ],
            'whatsapp' => $whatsapp,
            'linkWhatsapp' => $linkWhatsapp,
        ]);
    }
}