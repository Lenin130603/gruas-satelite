<?php

namespace App\Console\Commands;

use App\Models\Importacion;
use App\Models\Vehiculo;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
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

        $this->info("Leyendo archivo: {$archivo}");

        $filas = Excel::toArray(new \App\Imports\VehiculosImport, $ruta)[0] ?? [];

        if (empty($filas)) {
            $this->error('El archivo está vacío.');
            return self::FAILURE;
        }

        // Buscar la fila que contiene los headers
        $filaHeader = null;
        $mapeoColumnas = [];

        foreach ($filas as $indice => $fila) {
            $valores = array_map(fn ($v) => strtoupper(trim((string) $v)), $fila);
            if (in_array('PLACAS', $valores) && in_array('MARCA', $valores)) {
                $filaHeader = $indice;
                foreach ($fila as $col => $nombre) {
                    $mapeoColumnas[$col] = strtoupper(trim((string) $nombre));
                }
                break;
            }
        }

        if ($filaHeader === null) {
            $this->error('No se encontraron los headers en el archivo.');
            return self::FAILURE;
        }

        $this->info('Headers encontrados en fila ' . ($filaHeader + 1));

        $col = function (string ...$nombres) use ($mapeoColumnas) {
            foreach ($nombres as $nombre) {
                $idx = array_search($nombre, $mapeoColumnas, true);
                if ($idx !== false) {
                    return $idx;
                }
            }
            return null;
        };

        $idxNumero = $col('N°', 'Nº', 'N');
        $idxPlaca = $col('PLACAS');
        $idxSerial = $col('SERIAL CARROCERIA');
        $idxMarca = $col('MARCA');
        $idxModelo = $col('MODELO');
        $idxAnio = $col('AÑO', 'ANO');
        $idxClase = $col('CLASE');
        $idxColor = $col('COLOR');
        $idxIngreso = $col('INGRESO');
        $idxMotivo = $col('MOTIVO');
        $idxOrden = $col('A ORDEN DE', 'A LA ORDEN DE');
        $idxExpediente = $col('EXPEDIENTE');
        $idxDiario = $col('DIARIO');

        $datos = array_slice($filas, $filaHeader + 1);
        $total = count($datos);
        $importados = 0;
        $errores = 0;

        $this->info("Total de filas a procesar: {$total}");

        DB::beginTransaction();

        try {
            Vehiculo::truncate();

            $barra = $this->output->createProgressBar($total);
            $barra->start();

            foreach ($datos as $fila) {
                $numero = $idxNumero !== null ? ($fila[$idxNumero] ?? null) : null;
                $placa = trim((string) ($fila[$idxPlaca] ?? ''));
                $serial = trim((string) ($fila[$idxSerial] ?? ''));

                // Saltar filas vacías o de totales (que traen =SUM)
                if ((empty($placa) && empty($serial)) || str_starts_with((string) $numero, '=')) {
                    $barra->advance();
                    continue;
                }

                try {
                    Vehiculo::create([
                        'numero_registro' => is_numeric($numero) ? (int) $numero : null,
                        'placa' => $this->normalizarPlaca($placa),
                        'serial_carroceria' => $serial ?: null,
                        'marca' => trim((string) ($fila[$idxMarca] ?? '')) ?: null,
                        'modelo' => trim((string) ($fila[$idxModelo] ?? '')) ?: null,
                        'anio' => $this->parsearAnio($fila[$idxAnio] ?? null),
                        'clase' => trim((string) ($fila[$idxClase] ?? '')) ?: null,
                        'color' => trim((string) ($fila[$idxColor] ?? '')) ?: null,
                        'ingreso' => $this->parsearFecha($fila[$idxIngreso] ?? null),
                        'motivo' => trim((string) ($fila[$idxMotivo] ?? '')) ?: null,
                        'a_orden_de' => trim((string) ($fila[$idxOrden] ?? '')) ?: null,
                        'expediente' => trim((string) ($fila[$idxExpediente] ?? '')) ?: null,
                        'diario_usd' => $this->parsearDiario($fila[$idxDiario] ?? null, $fila[$idxClase] ?? ''),
                        'estado_publico' => 'Depositado',
                    ]);
                    $importados++;
                } catch (\Throwable $e) {
                    $errores++;
                    $this->newLine();
                    $this->warn('Error: ' . $e->getMessage());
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

            DB::commit();

            $this->info('✓ Importación completada');
            $this->info("  Registros importados: {$importados}");
            $this->info("  Errores: {$errores}");

            return self::SUCCESS;
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('Error durante la importación: ' . $e->getMessage());
            return self::FAILURE;
        }
    }

    private function parsearFecha($valor): ?string
    {
        if (empty($valor)) {
            return null;
        }

        if (is_numeric($valor)) {
            try {
                return ExcelDate::excelToDateTimeObject($valor)->format('Y-m-d H:i:s');
            } catch (\Throwable $e) {
                return null;
            }
        }

        try {
            return Carbon::parse($valor)->format('Y-m-d H:i:s');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function parsearAnio($valor): ?int
    {
        if (empty($valor)) {
            return null;
        }

        $valor = trim((string) $valor);
        if (! is_numeric($valor)) {
            return null;
        }

        $anio = (int) $valor;
        if ($anio === 0) {
            return null;
        }

        if ($anio < 100) {
            $anio += $anio >= 30 ? 1900 : 2000;
        }

        return $anio;
    }

    private function parsearDiario($valor, string $clase): float
    {
        if (is_numeric($valor)) {
            return (float) $valor;
        }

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
        if (in_array($placa, $sinPlaca, true) || str_contains($placa, 'S/PLACA')) {
            return null;
        }
        return $placa;
    }
}