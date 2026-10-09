<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

interface Vehiculo {
    placa: string;
    serial_carroceria: string;
    marca: string;
    modelo: string;
    anio: number | null;
    clase: string;
    color: string;
    ingreso: string;
    dias_transcurridos: number;
    diario_usd: number;
    deuda_usd: number;
    deuda_bs: number | null;
    motivo: string;
    a_orden_de: string;
    expediente: string;
}

defineProps<{
    vehiculo: Vehiculo;
    tasaBcv: number;
}>();

const formatearNumero = (n: number) =>
    new Intl.NumberFormat('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n);

const formatearNumeroGrande = (n: number) =>
    new Intl.NumberFormat('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n);
</script>

<template>
    <Head :title="`Admin - ${vehiculo.placa}`" />

    <div class="p-6 md:p-8 max-w-5xl mx-auto">
        <Link
            href="/admin/consultar"
            class="inline-flex items-center gap-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 hover:border-purple-500 hover:shadow-md text-zinc-700 dark:text-zinc-300 hover:text-purple-600 dark:hover:text-purple-400 font-medium px-4 py-2 rounded-lg transition-all group"
        >
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Nueva consulta
        </Link>

        <div class="mt-6 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-purple-600 to-purple-800 p-6 text-white">
                <div class="grid grid-cols-1 md:grid-cols-[1fr_auto] gap-4 items-start">
                    <div class="min-w-0">
                        <p class="text-purple-100 text-sm font-medium uppercase tracking-wide">Consulta de Vehículo</p>
                        <h1 class="text-2xl md:text-3xl font-bold mt-1 break-words">
                            {{ vehiculo.marca }} {{ vehiculo.modelo }}
                        </h1>
                        <p class="text-purple-100 mt-1">
                            {{ vehiculo.clase }} · {{ vehiculo.anio || 'N/D' }} · {{ vehiculo.color }}
                        </p>
                    </div>
                    <div class="text-left md:text-right shrink-0">
                        <p class="text-purple-100 text-xs uppercase tracking-wide">Placa</p>
                        <p class="text-2xl md:text-3xl font-bold font-mono">{{ vehiculo.placa }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6 grid md:grid-cols-2 gap-x-8 gap-y-5">
                <div class="border-l-4 border-purple-500 pl-4">
                    <p class="text-xs text-zinc-500 uppercase tracking-wide mb-1">Serial de carrocería</p>
                    <p class="text-lg font-semibold text-zinc-900 dark:text-white break-all">
                        {{ vehiculo.serial_carroceria || 'N/D' }}
                    </p>
                </div>
                <div class="border-l-4 border-purple-500 pl-4">
                    <p class="text-xs text-zinc-500 uppercase tracking-wide mb-1">Ingreso al estacionamiento</p>
                    <p class="text-lg font-semibold text-zinc-900 dark:text-white">{{ vehiculo.ingreso }}</p>
                </div>
                <div class="border-l-4 border-red-500 pl-4">
                    <p class="text-xs text-zinc-500 uppercase tracking-wide mb-1">Motivo</p>
                    <p class="text-lg font-semibold text-zinc-900 dark:text-white">{{ vehiculo.motivo || 'N/D' }}</p>
                </div>
                <div class="border-l-4 border-orange-500 pl-4">
                    <p class="text-xs text-zinc-500 uppercase tracking-wide mb-1">A la orden de</p>
                    <p class="text-lg font-semibold text-zinc-900 dark:text-white">{{ vehiculo.a_orden_de || 'N/D' }}</p>
                </div>
                <div class="md:col-span-2 border-l-4 border-amber-500 pl-4">
                    <p class="text-xs text-zinc-500 uppercase tracking-wide mb-1">Expediente</p>
                    <p class="text-lg font-semibold text-zinc-900 dark:text-white font-mono">
                        {{ vehiculo.expediente || 'S/N' }}
                    </p>
                </div>
            </div>

            <div class="border-t border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 p-6">
                <h2 class="text-xl font-bold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    Cálculo de Deuda
                </h2>

                <div class="space-y-3">
                    <div class="flex justify-between items-center py-3 border-b border-zinc-200 dark:border-zinc-800">
                        <span class="text-zinc-600 dark:text-zinc-400">Días depositados</span>
                        <span class="font-mono font-semibold text-zinc-900 dark:text-white">
                            {{ vehiculo.dias_transcurridos.toLocaleString('es-VE') }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-3 border-b border-zinc-200 dark:border-zinc-800">
                        <span class="text-zinc-600 dark:text-zinc-400">Tarifa diaria ({{ vehiculo.clase }})</span>
                        <span class="font-mono font-semibold text-zinc-900 dark:text-white">
                            ${{ formatearNumero(vehiculo.diario_usd) }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-4 bg-zinc-900 dark:bg-zinc-800 px-5 rounded-lg">
                        <span class="font-semibold text-white">Total en dólares</span>
                        <span class="text-3xl font-bold text-white font-mono">
                            ${{ formatearNumeroGrande(vehiculo.deuda_usd) }}
                        </span>
                    </div>

                    <div
                        v-if="vehiculo.deuda_bs"
                        class="flex justify-between items-center py-4 bg-gradient-to-r from-emerald-600 to-emerald-700 px-5 rounded-lg"
                    >
                        <span class="font-semibold text-white">Total en bolívares</span>
                        <span class="text-3xl font-bold text-white font-mono">
                            Bs {{ formatearNumeroGrande(vehiculo.deuda_bs) }}
                        </span>
                    </div>

                    <p v-if="tasaBcv > 0" class="text-xs text-zinc-500 text-right">
                        Tasa BCV aplicada: <strong>{{ tasaBcv }} Bs/$</strong>
                    </p>
                    <p v-else class="text-xs text-amber-600 text-right font-medium">
                        ⚠️ No hay tasa BCV configurada. Cárgala en el panel.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>