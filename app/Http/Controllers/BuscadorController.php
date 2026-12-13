<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use App\Models\Documento;
use App\Models\TasaBcv;
use App\Models\Vehiculo;
use App\Models\VehiculoEntregado;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Carbon\Carbon; // <-- IMPORTANTE: Para manejar las fechas

class BuscadorController extends Controller
{
    public function index()
    {
        $documentos = Documento::orderBy('fecha_publicacion', 'desc')->get();

        // 1. Traer DEPOSITADOS y formatear
        $depositados = Vehiculo::select(
            'numero_registro', 'placa', 'serial_carroceria', 'marca', 'modelo', 'anio', 
            'color', 'ingreso', 'motivo', 'a_orden_de', 'expediente', 'estado_publico'
        )->get()->map(function ($v) {
            return [
                'id' => 'dep_' . $v->id,
                'numero_registro' => $v->numero_registro,
                'placa' => $v->placa,
                'serial_carroceria' => $v->serial_carroceria,
                'marca' => $v->marca,
                'modelo' => $v->modelo,
                'anio' => $v->anio,
                'color' => $v->color,
                // Usamos Carbon::parse para evitar errores si viene como texto
                'ingreso_formateado' => $v->ingreso ? Carbon::parse($v->ingreso)->format('d/m/Y') : null,
                'salida_formateada' => null,
                'quien_entrega' => null,
                'quien_retira' => null,
                'cedula' => null,
                'motivo' => $v->motivo,
                'a_orden_de' => $v->a_orden_de,
                'expediente' => $v->expediente,
                'estado_publico' => 'Depositado',
            ];
        });

        // 2. Traer ENTREGADOS y formatear
        $entregados = VehiculoEntregado::select(
            'numero_registro', 'placa', 'serial_carroceria', 'marca', 'modelo', 'anio', 
            'color', 'ingreso', 'salida', 'quien_entrega', 'quien_retira', 'cedula', 
            'motivo', 'a_orden_de', 'expediente', 'estado_publico'
        )->get()->map(function ($v) {
            return [
                'id' => 'ent_' . $v->id,
                'numero_registro' => $v->numero_registro,
                'placa' => $v->placa,
                'serial_carroceria' => $v->serial_carroceria,
                'marca' => $v->marca,
                'modelo' => $v->modelo,
                'anio' => $v->anio,
                'color' => $v->color,
                'ingreso_formateado' => $v->ingreso ? Carbon::parse($v->ingreso)->format('d/m/Y') : null,
                // Usamos Carbon::parse para evitar el error en la Salida
                'salida_formateada' => $v->salida ? Carbon::parse($v->salida)->format('d/m/Y') : null, 
                'quien_entrega' => $v->quien_entrega,
                'quien_retira' => $v->quien_retira,
                'cedula' => $v->cedula,
                'motivo' => $v->motivo,
                'a_orden_de' => $v->a_orden_de,
                'expediente' => $v->expediente,
                'estado_publico' => 'Entregado',
            ];
        });

        // 3. Unir ambas listas y ordenar por número de registro
        $todosLosVehiculos = $depositados->concat($entregados)->sortBy('numero_registro')->values();

        // 4. Paginación manual (50 por página)
        $page = request()->get('page', 1);
        $perPage = 50;
        $paginatedVehiculos = new LengthAwarePaginator(
            $todosLosVehiculos->forPage($page, $perPage),
            $todosLosVehiculos->count(),
            $perPage,
            $page,
            ['path' => Paginator::resolveCurrentPath()]
        );

        return Inertia::render('Buscador/Index', [
            'whatsapp' => Configuracion::obtener('whatsapp_fijo', ''),
            'tasaBcv' => TasaBcv::actual()?->tasa ?? 0,
            'documentos' => $documentos,
            'vehiculos' => $paginatedVehiculos,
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
                'motivo' => $vehiculo->motivo,
                'a_orden_de' => $vehiculo->a_orden_de,
                'expediente' => $vehiculo->expediente,
            ],
            'whatsapp' => $whatsapp,
            'linkWhatsapp' => $linkWhatsapp,
        ]);
    }
}