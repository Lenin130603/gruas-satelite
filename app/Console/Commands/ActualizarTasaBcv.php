<?php

namespace App\Console\Commands;

use App\Models\TasaBcv;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ActualizarTasaBcv extends Command
{
    protected $signature = 'tasa:actualizar';
    protected $description = 'Obtiene la tasa BCV del día desde una API pública';

    public function handle(): int
    {
        $this->info('Consultando tasa BCV...');

        $tasa = $this->obtenerTasaBcv();

        if (! $tasa) {
            $this->error('No se pudo obtener la tasa BCV de ninguna fuente.');
            return self::FAILURE;
        }

        TasaBcv::updateOrCreate(
            ['fecha' => today()],
            ['tasa' => $tasa, 'fuente' => 'api_automatica']
        );

        $this->info("✓ Tasa actualizada: {$tasa} Bs/\$");

        return self::SUCCESS;
    }

    private function obtenerTasaBcv(): ?float
    {
        // Fuente 1: pydolarve.org
        try {
            $respuesta = Http::timeout(10)->get('https://pydolarve.org/api/v1/dollar?page=bcv');
            if ($respuesta->successful()) {
                $data = $respuesta->json();
                $tasa = $data['price'] ?? $data['monitors']['bcv']['price'] ?? null;
                if ($tasa && is_numeric($tasa)) {
                    $this->line('  Fuente: pydolarve.org');
                    return (float) $tasa;
                }
            }
        } catch (\Throwable $e) {
            $this->warn('Fuente 1 falló: ' . $e->getMessage());
        }

        // Fuente 2: dolarapi.com
        try {
            $respuesta = Http::timeout(10)->get('https://ve.dolarapi.com/v1/dolares/oficial');
            if ($respuesta->successful()) {
                $data = $respuesta->json();
                $tasa = $data['promedio'] ?? null;
                if ($tasa && is_numeric($tasa)) {
                    $this->line('  Fuente: dolarapi.com');
                    return (float) $tasa;
                }
            }
        } catch (\Throwable $e) {
            $this->warn('Fuente 2 falló: ' . $e->getMessage());
        }

        return null;
    }
}