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
</script>

<template>
    <Head :title="`Admin - ${vehiculo.placa}`" />

    <div class="p-4 md:p-8 max-w-5xl mx-auto">
        <Link
            href="/admin/consultar"
            class="inline-flex items-center gap-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 hover:border-purple-500 hover:shadow-md text-zinc-700 dark:text-zinc-300 hover:text-purple-600 dark:hover:text-purple-400 font-medium px-4 py-2 rounded-lg transition-all group text-sm md:text-base"
        >
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Nueva consulta
        </Link>

        <div class="mt-4 md:mt-6 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 shadow-lg overflow-hidden">
            <!-- Header púrpura -->
            <div class="bg-gradient-to-r from-purple-600 to-purple-800 p-4 md:p-6 text-white">
                <p class="text-purple-100 text-xs md:text-sm font-medium uppercase tracking-wide">Consulta de Vehículo</p>
                <h1 class="text-xl md:text-3xl font-bold mt-1 break-words">
                    {{ vehiculo.marca }} {{ vehiculo.modelo }}
                </h1>
                <p class="text-purple-100 text-sm md:text-base mt-1">
                    {{ vehiculo.clase }} · {{ vehiculo.anio || 'N/D' }} · {{ vehiculo.color }}
                </p>
                <div class="mt-3 pt-3 border-t border-purple-400/30">
                    <p class="text-purple-100 text-xs uppercase tracking-wide">Placa</p>
                    <p class="text-2xl md:text-3xl font-bold font-mono break-all">{{ vehiculo.placa }}</p>
                </div>
            </div>

            <!-- Datos del vehículo -->
            <div class="p-4 md:p-6 grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-x-8 md:gap-y-5">
                <div class="border-l-4 border-purple-500 pl-3 md:pl-4">
                    <p class="text-xs text-zinc-500 uppercase tracking-wide mb-1">Serial de carrocería</p>
                    <p class="text-sm md:text-lg font-semibold text-zinc-900 dark:text-white break-all">
                        {{ vehiculo.serial_carroceria || 'N/D' }}
                    </p>
                </div>
                <div class="border-l-4 border-purple-500 pl-3 md:pl-4">
                    <p class="text-xs text-zinc-500 uppercase tracking-wide mb-1">Ingreso al estacionamiento</p>
                    <p class="text-sm md:text-lg font-semibold text-zinc-900 dark:text-white">{{ vehiculo.ingreso }}</p>
                </div>
                <div class="border-l-4 border-red-500 pl-3 md:pl-4">
                    <p class="text-xs text-zinc-500 uppercase tracking-wide mb-1">Motivo</p>
                    <p class="text-sm md:text-lg font-semibold text-zinc-900 dark:text-white">{{ vehiculo.motivo || 'N/D' }}</p>
                </div>
                <div class="border-l-4 border-orange-500 pl-3 md:pl-4">
                    <p class="text-xs text-zinc-500 uppercase tracking-wide mb-1">A la orden de</p>
                    <p class="text-sm md:text-lg font-semibold text-zinc-900 dark:text-white">{{ vehiculo.a_orden_de || 'N/D' }}</p>
                </div>
                <div class="md:col-span-2 border-l-4 border-amber-500 pl-3 md:pl-4">
                    <p class="text-xs text-zinc-500 uppercase tracking-wide mb-1">Expediente</p>
                    <p class="text-sm md:text-lg font-semibold text-zinc-900 dark:text-white font-mono break-all">
                        {{ vehiculo.expediente || 'S/N' }}
                    </p>
                </div>
            </div>

            <!-- Cálculo de deuda -->
            <div class="border-t border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 p-4 md:p-6">
                <h2 class="text-lg md:text-xl font-bold text-zinc-900 dark:text-white mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    Cálculo de Deuda
                </h2>

                <div class="space-y-2 md:space-y-3">
                    <div class="flex justify-between items-center py-2 md:py-3 border-b border-zinc-200 dark:border-zinc-800 text-sm md:text-base">
                        <span class="text-zinc-600 dark:text-zinc-400">Días depositados</span>
                        <span class="font-mono font-semibold text-zinc-900 dark:text-white">
                            {{ vehiculo.dias_transcurridos.toLocaleString('es-VE') }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-2 md:py-3 border-b border-zinc-200 dark:border-zinc-800 text-sm md:text-base">
                        <span class="text-zinc-600 dark:text-zinc-400">Tarifa diaria ({{ vehiculo.clase }})</span>
                        <span class="font-mono font-semibold text-zinc-900 dark:text-white">
                            ${{ formatearNumero(vehiculo.diario_usd) }}
                        </span>
                    </div>

                    <!-- Total USD -->
                    <div class="bg-zinc-900 dark:bg-zinc-800 px-3 md:px-5 py-3 md:py-4 rounded-lg">
                        <p class="text-white text-xs md:text-sm mb-1">Total en dólares</p>
                        <p class="text-2xl md:text-3xl font-bold text-white font-mono break-all">
                            ${{ formatearNumero(vehiculo.deuda_usd) }}
                        </p>
                    </div>

                    <!-- Total Bs -->
                    <div
                        v-if="vehiculo.deuda_bs"
                        class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-3 md:px-5 py-3 md:py-4 rounded-lg"
                    >
                        <p class="text-white text-xs md:text-sm mb-1">Total en bolívares</p>
                        <p class="text-2xl md:text-3xl font-bold text-white font-mono break-all">
                            Bs {{ formatearNumero(vehiculo.deuda_bs) }}
                        </p>
                    </div>

                    <p v-if="tasaBcv > 0" class="text-xs text-zinc-500 text-right pt-2">
                        Tasa BCV aplicada: <strong>{{ tasaBcv }} Bs/$</strong>
                    </p>
                    <p v-else class="text-xs text-amber-600 text-right font-medium pt-2">
                        ⚠️ No hay tasa BCV configurada. Cárgala en el panel.
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>