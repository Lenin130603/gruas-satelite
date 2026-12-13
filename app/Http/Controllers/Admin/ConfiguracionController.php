<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuracion;
use App\Models\ConsultaAdmin;
use App\Models\Importacion;
use App\Models\TasaBcv;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ConfiguracionController extends Controller
{
    public function dashboard()
    {
        return Inertia::render('Admin/Dashboard', [
            'totalVehiculos' => Vehiculo::count(),
            'whatsapp' => Configuracion::obtener('whatsapp_fijo', ''),
            'tasaBcv' => TasaBcv::actual()?->tasa ?? 0,
            'tasaFecha' => TasaBcv::actual()?->fecha?->format('d/m/Y') ?? null,
            'tasaFuente' => TasaBcv::actual()?->fuente ?? null,
            'ultimaImportacion' => Importacion::latest()->first(),
        ]);
    }

    // ─────────────────────────── WHATSAPP ───────────────────────────
    public function whatsappForm()
    {
        return Inertia::render('Admin/Whatsapp', [
            'whatsapp' => Configuracion::obtener('whatsapp_fijo', ''),
        ]);
    }

    public function whatsappGuardar(Request $request)
    {
        $request->validate([
            'whatsapp' => 'required|string|min:10|max:20',
        ]);

        $numero = preg_replace('/\D/', '', $request->input('whatsapp'));
        Configuracion::establecer('whatsapp_fijo', $numero);

        return redirect()->route('admin.whatsapp.form')->with('success', 'Número de WhatsApp actualizado.');
    }

    // ─────────────────────────── TASA BCV ───────────────────────────
    public function tasaBcvForm()
    {
        $tasa = TasaBcv::actual();

        return Inertia::render('Admin/TasaBcv', [
            'tasaActual' => $tasa?->tasa ?? 0,
            'fechaActual' => $tasa?->fecha?->format('d/m/Y') ?? '',
            'fuenteActual' => $tasa?->fuente ?? '',
        ]);
    }

    public function tasaBcvGuardar(Request $request)
    {
        $request->validate([
            'tasa' => 'required|numeric|min:0.01',
        ]);

        TasaBcv::updateOrCreate(
            ['fecha' => today()],
            ['tasa' => $request->input('tasa'), 'fuente' => 'manual']
        );

        return redirect()->route('admin.tasa.form')->with('success', 'Tasa BCV actualizada manualmente.');
    }

    public function tasaBcvActualizarAhora()
    {
        try {
            Artisan::call('tasa:actualizar');
            $output = Artisan::output();

            if (str_contains($output, 'No se pudo')) {
                return back()->with('error', 'No se pudo obtener la tasa automáticamente. Cárgala manualmente.');
            }

            return back()->with('success', 'Tasa actualizada automáticamente desde API.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // ─────────────────────────── CONSULTAR ───────────────────────────
    public function consultarForm()
    {
        return Inertia::render('Admin/Consultar');
    }

    public function consultar(Request $request)
    {
        $request->validate([
            'termino' => 'required|string|min:3|max:50',
        ]);

        $termino = $request->input('termino');
        $vehiculo = Vehiculo::buscar($termino);

        if (! $vehiculo) {
            return back()->with('error', 'No se encontró registro con los datos suministrados.');
        }

        $tasaBcv = TasaBcv::actual()?->tasa ?? 0;
        $deudaUsd = $vehiculo->deuda_usd;
        $deudaBs = $tasaBcv > 0 ? round($deudaUsd * (float) $tasaBcv, 2) : null;

        ConsultaAdmin::create([
            'user_id' => $request->user()->id,
            'placa_o_serial' => $termino,
            'deuda_usd' => $deudaUsd,
            'deuda_bs' => $deudaBs ?? 0,
            'tasa_bcv' => $tasaBcv,
        ]);

        return Inertia::render('Admin/Resultado', [
            'vehiculo' => [
                'placa' => $vehiculo->placa ?? 'S/PLACAS',
                'serial_carroceria' => $vehiculo->serial_carroceria,
                'marca' => $vehiculo->marca,
                'modelo' => $vehiculo->modelo,
                'anio' => $vehiculo->anio,
                'clase' => $vehiculo->clase,
                'color' => $vehiculo->color,
                'ingreso' => $vehiculo->ingreso?->format('d/m/Y'),
                'dias_transcurridos' => $vehiculo->dias_transcurridos,
                'diario_usd' => (float) $vehiculo->diario_usd,
                'deuda_usd' => $deudaUsd,
                'deuda_bs' => $deudaBs,
                'motivo' => $vehiculo->motivo,
                'a_orden_de' => $vehiculo->a_orden_de,
                'expediente' => $vehiculo->expediente,
            ],
            'tasaBcv' => $tasaBcv,
        ]);
    }

    // ─────────────────────────── IMPORTAR ───────────────────────────

    public function importarForm()
    {
        return Inertia::render('Admin/Importar', [
            'ultimaImportacion' => Importacion::latest()->first(),
        ]);
    }

    public function importar(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        $archivoOriginal = $request->file('archivo');
        $nombreArchivo = 'vehiculos_import_' . now()->format('Y_m_d_His') . '.xlsx';
        
        // 🔥 CORRECCIÓN AQUÍ: Movemos el archivo directamente a storage/app/ (donde el comando lo busca)
        $archivoOriginal->move(storage_path('app'), $nombreArchivo);

        try {
            DB::transaction(function () use ($nombreArchivo) {
                // 1. Borramos de forma segura (se puede revertir)
                Vehiculo::query()->delete(); 
                
                // 2. Ejecutamos el comando
                $exitCode = Artisan::call('vehiculos:importar', ['archivo' => $nombreArchivo]);
                
                // 3. Si el comando devuelve error (1), lanzamos una excepción para que se revierta el borrado
                if ($exitCode !== 0) {
                    throw new \Exception('El comando de Artisan falló al leer el Excel. Revisa los logs.');
                }
            });

            $salida = Artisan::output();

            return redirect()->route('admin.importar.form')
                ->with('success', 'Importación completada. Los registros antiguos han sido reemplazados.')
                ->with('salida', $salida);
        } catch (\Throwable $e) {
            return redirect()->route('admin.importar.form')
                ->with('error', 'Error en la importación: ' . $e->getMessage());
        }
    }
}