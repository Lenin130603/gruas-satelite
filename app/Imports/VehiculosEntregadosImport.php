<?php

namespace App\Imports;

use App\Models\VehiculoEntregado;
use App\Models\Vehiculo;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class VehiculosEntregadosImport implements ToModel, WithStartRow
{
    // Los datos comienzan en la fila 4 (Fila 1: Título, Fila 2: Vacía, Fila 3: Encabezados)
    public function startRow(): int
    {
        return 4; 
    }

    public function model(array $row): ?Model
    {
        // Leemos por la posición exacta de la columna según tu Excel
        $n = $row[0] ?? null;
        $marca = $row[1] ?? null;
        $modelo = $row[2] ?? null;
        $placa = $row[3] ?? null;
        $serial = $row[4] ?? null;
        $ingreso = $row[5] ?? null;
        $salida = $row[6] ?? null;
        $quien_entrega = $row[7] ?? null;
        $quien_retira = $row[8] ?? null;
        $cedula = $row[9] ?? null;

        // Si la fila está vacía, la ignoramos
        if (empty($n) && empty($placa) && empty($serial)) {
            return null;
        }

        // Convertir fechas
        $fechaIngreso = $this->parseFecha($ingreso);
        $fechaSalida = $this->parseFecha($salida);

        // Buscar el expediente/motivo original en depositados si es necesario
        $vehiculoOriginal = null;
        if ($serial) $vehiculoOriginal = Vehiculo::where('serial_carroceria', $serial)->first();
        if (!$vehiculoOriginal && $placa) $vehiculoOriginal = Vehiculo::where('placa', $placa)->first();

        return new VehiculoEntregado([
            'numero_registro'   => $n,
            'marca'             => $marca,
            'modelo'            => $modelo,
            'placa'             => $placa,
            'serial_carroceria' => $serial,
            'ingreso'           => $fechaIngreso, 
            'salida'            => $fechaSalida,
            'quien_entrega'     => $quien_entrega,
            'quien_retira'      => $quien_retira,
            'cedula'            => $cedula,
            
            // Estos se buscan en la base de datos
            'anio'              => $vehiculoOriginal?->anio,
            'color'             => $vehiculoOriginal?->color,
            'motivo'            => $vehiculoOriginal?->motivo,
            'a_orden_de'        => $vehiculoOriginal?->a_orden_de,
            'expediente'        => $vehiculoOriginal?->expediente,
            
            'estado_publico'    => 'Entregado',
        ]);
    }

    private function parseFecha($valor): ?string
    {
        if (empty($valor)) return null;
        if (is_numeric($valor)) {
            try { return Date::excelToDateTimeObject($valor)->format('Y-m-d H:i:s'); } catch (\Throwable $e) { return null; }
        }
        try { return Carbon::parse($valor)->format('Y-m-d H:i:s'); } catch (\Throwable $e) { return null; }
    }
}