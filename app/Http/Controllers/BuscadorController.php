<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use App\Models\TasaBcv;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BuscadorController extends Controller
{
    public function index()
    {
        return Inertia::render('Buscador/Index', [
            'whatsapp' => Configuracion::obtener('whatsapp_fijo', ''),
            'tasaBcv' => TasaBcv::actual()?->tasa ?? 0,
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
                'placa' => $vehiculo->placa ?? 'S/PLACAS',
                'serial_carroceria' => $vehiculo->serial_carroceria,
                'marca' => $vehiculo->marca,
                'modelo' => $vehiculo->modelo,
                'anio' => $vehiculo->anio,
                'clase' => $vehiculo->clase,
                'color' => $vehiculo->color,
                'ingreso' => $vehiculo->ingreso?->format('d/m/Y'),
                'estado_publico' => $vehiculo->estado_publico,
            ],
            'whatsapp' => $whatsapp,
            'linkWhatsapp' => $linkWhatsapp,
        ]);
    }
}