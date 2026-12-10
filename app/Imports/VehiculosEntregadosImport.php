<?php

namespace App\Imports;

use App\Models\VehiculoEntregado;
use App\Models\Vehiculo; // <-- IMPORTAMOS EL MODELO DE DEPOSITADOS
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class VehiculosEntregadosImport implements ToModel, WithHeadingRow
{
    public function headingRow(): int
    {
        return 2; 
    }

    public function model(array $row): ?Model
    {
        // 1. Lógica para convertir la fecha correctamente
        $fechaIngreso = null;
        if (isset($row['ingreso']) && $row['ingreso']) {
            try {
                if (is_numeric($row['ingreso'])) {
                    $fechaIngreso = Date::excelToDateTimeObject($row['ingreso'])->format('Y-m-d H:i:s');
                } else {
                    $fechaIngreso = Carbon::parse($row['ingreso'])->format('Y-m-d H:i:s');
                }
            } catch (\Exception $e) {
                $fechaIngreso = null; 
            }
        }

        // 2. MAGIA: Buscar el expediente en la base de datos de depositados
        $expediente = $row['expediente'] ?? null;
        
        // Si el Excel no trae expediente, lo buscamos en la base de datos
        if (empty($expediente)) {
            $vehiculoDepositado = Vehiculo::where('serial_carroceria', $row['serial_carroceria'])
                                          ->orWhere('numero_registro', $row['n'] ?? $row['n_'])
                                          ->first();
            
            if ($vehiculoDepositado && $vehiculoDepositado->expediente) {
                $expediente = $vehiculoDepositado->expediente;
            }
        }

        // 3. Guardamos el registro
        return new VehiculoEntregado([
            'numero_registro'   => $row['n'] ?? $row['n_'] ?? null,
            'placa'             => $row['placas'] ?? null,
            'serial_carroceria' => $row['serial_carroceria'] ?? null,
            'marca'             => $row['marca'] ?? null,
            'modelo'            => $row['modelo'] ?? null,
            'anio'              => $row['ano'] ?? null, 
            'color'             => $row['color'] ?? null,
            'ingreso'           => $fechaIngreso, 
            'motivo'            => $row['motivo'] ?? null,
            'a_orden_de'        => $row['a_la_orden_de'] ?? null,
            'expediente'        => $expediente, // <-- Asignamos el expediente encontrado o el del Excel
            'estado_publico'    => 'Entregado',
        ]);
    }
}