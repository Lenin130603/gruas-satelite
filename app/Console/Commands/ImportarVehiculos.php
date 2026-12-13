<?php

namespace App\Console\Commands;

use App\Models\Importacion;
use App\Models\Vehiculo;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ImportarVehiculos extends Command
{
    protected $signature = 'vehiculos:importar {archivo=vehiculos.xlsx}';
    protected $description = 'Importa los vehículos desde el archivo Excel';

    public function handle(): int
    {
        $archivo = $this->argument('archivo');
        $ruta = storage_path('app/' . $archivo);

        if (! file_exists($ruta)) {
            $this->error("No se encontró el archivo: {$ruta}");
            return self::FAILURE;
        }

        $filas = Excel::toArray(new \App\Imports\VehiculosImport, $ruta)[0] ?? [];

        if (empty($filas)) {
            $this->error('El archivo está vacío.');
            return self::FAILURE;
        }

        // 1. Encontrar la fila de encabezados
        $filaHeader = null;
        $headers = [];
        foreach ($filas as $indice => $fila) {
            $valores = array_map(fn($v) => strtoupper(trim((string) $v)), $fila);
            $textoFila = implode(' ', $valores);
            if (str_contains($textoFila, 'PLACA') && str_contains($textoFila, 'MARCA')) {
                $filaHeader = $indice;
                $headers = $valores;
                break;
            }
        }

        if ($filaHeader === null) {
            $this->error('No se pudo detectar la fila de encabezados.');
            return self::FAILURE;
        }

        // 2. Mapear dinámicamente los índices de las columnas basándonos en los nombres
        $idxN = array_search('N°', $headers) ?? array_search('N', $headers) ?? 0;
        $idxPlaca = array_search('PLACAS', $headers) ?? array_search('PLACA', $headers) ?? 1;
        $idxSerial = array_search('SERIAL CARROCERIA', $headers) ?? array_search('SERIAL DE CARROCERIA', $headers) ?? 2;
        $idxMarca = array_search('MARCA', $headers) ?? 3;
        $idxModelo = array_search('MODELO', $headers) ?? 4;
        $idxAnio = array_search('AÑO', $headers) ?? array_search('ANO', $headers) ?? 5;
        
        // Columnas variables (dependen de si es el Excel viejo o el nuevo)
        $idxClase = array_search('CLASE', $headers);
        $idxColor = array_search('COLOR', $headers);
        $idxIngreso = array_search('INGRESO', $headers);
        $idxMotivo = array_search('MOTIVO', $headers);
        $idxOrden = array_search('A ORDEN DE', $headers) ?? array_search('A LA ORDEN DE', $headers);
        $idxExpediente = array_search('EXPEDIENTE', $headers);
        $idxDiario = array_search('DIARIO', $headers);

        // Si no encuentra "CLASE", es el Excel viejo (10 columnas), ajustamos los índices
        if ($idxClase === false) {
            $idxColor = 6;
            $idxIngreso = 7;
            $idxMotivo = 8;
            $idxOrden = 9;
        }

        $datos = array_slice($filas, $filaHeader + 1);
        $total = count($datos);
        $importados = 0;
        $errores = 0;

        $this->info("Total de filas a procesar: {$total}");
        $barra = $this->output->createProgressBar($total);
        $barra->start();

        foreach ($datos as $fila) {
            $numero = $fila[$idxN] ?? null;
            $placa = trim((string) ($fila[$idxPlaca] ?? ''));
            $serial = trim((string) ($fila[$idxSerial] ?? ''));

            if ((empty($placa) && empty($serial)) || str_starts_with((string) $numero, '=')) {
                $barra->advance();
                continue;
            }

            try {
                $data = [
                    'numero_registro' => is_numeric($numero) ? (int) $numero : null,
                    'placa' => $this->normalizarPlaca($placa),
                    'serial_carroceria' => $serial ?: null,
                    'marca' => trim((string) ($fila[$idxMarca] ?? '')) ?: null,
                    'modelo' => trim((string) ($fila[$idxModelo] ?? '')) ?: null,
                    'anio' => $this->parsearAnio($fila[$idxAnio] ?? null),
                    'estado_publico' => 'Depositado',
                ];

                // Agregar campos opcionales si existen en el Excel
                if ($idxClase !== false) $data['clase'] = trim((string) ($fila[$idxClase] ?? '')) ?: null;
                if ($idxColor !== false) $data['color'] = trim((string) ($fila[$idxColor] ?? '')) ?: null;
                if ($idxIngreso !== false) $data['ingreso'] = $this->parsearFecha($fila[$idxIngreso] ?? null);
                if ($idxMotivo !== false) $data['motivo'] = trim((string) ($fila[$idxMotivo] ?? '')) ?: null;
                if ($idxOrden !== false) $data['a_orden_de'] = trim((string) ($fila[$idxOrden] ?? '')) ?: null;
                if ($idxExpediente !== false) $data['expediente'] = trim((string) ($fila[$idxExpediente] ?? '')) ?: null;
                if ($idxDiario !== false) $data['diario_usd'] = $this->parsearDiario($fila[$idxDiario] ?? null, $data['clase'] ?? '');

                Vehiculo::create($data);
                $importados++;
            } catch (\Throwable $e) {
                $errores++;
                $this->newLine();
                $this->warn('Error en fila: ' . $e->getMessage());
            }
            $barra->advance();
        }

        $barra->finish();
        $this->newLine(2);

        Importacion::create([
            'archivo' => $archivo,
            'user_id' => null,
            'total_registros' => $importados,
            'total_errores' => $errores,
            'estado' => 'completado',
            'notas' => 'Importación desde comando artisan',
        ]);

        $this->info('✓ Importación completada');
        $this->info("  Registros importados: {$importados}");
        $this->info("  Errores: {$errores}");

        return self::SUCCESS;
    }

    private function parsearFecha($valor): ?string
    {
        if (empty($valor)) return null;
        if (is_numeric($valor)) {
            try { return ExcelDate::excelToDateTimeObject($valor)->format('Y-m-d H:i:s'); } catch (\Throwable $e) { return null; }
        }
        try { return Carbon::parse($valor)->format('Y-m-d H:i:s'); } catch (\Throwable $e) { return null; }
    }

    private function parsearAnio($valor): ?int
    {
        if (empty($valor)) return null;
        $valor = trim((string) $valor);
        if (! is_numeric($valor)) return null;
        $anio = (int) $valor;
        if ($anio === 0) return null;
        if ($anio < 100) $anio += $anio >= 30 ? 1900 : 2000;
        return $anio;
    }

    private function parsearDiario($valor, string $clase): float
    {
        if (is_numeric($valor)) return (float) $valor;
        $clase = strtoupper(trim($clase));
        return match (true) {
            str_contains($clase, 'MOTO') => 1.0,
            str_contains($clase, 'CAMION'), str_contains($clase, 'BUS'), str_contains($clase, 'PLATAFORMA') => 3.0,
            default => 2.0,
        };
    }

    private function normalizarPlaca(string $placa): ?string
    {
        $placa = strtoupper(trim($placa));
        $sinPlaca = ['S/P', 'SP', 'S/PLACA', 'S/PLACAS', 'S*PLACA', ''];
        if (in_array($placa, $sinPlaca, true) || str_contains($placa, 'S/PLACA')) return null;
        return $placa;
    }
} 