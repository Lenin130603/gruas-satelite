<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    totalVehiculos: number;
    whatsapp: string;
    tasaBcv: number;
    tasaFecha: string | null;
    tasaFuente: string | null;
    ultimaImportacion: { total_registros: number; created_at: string } | null;
}>();

const formatearTasa = (n: number) =>
    new Intl.NumberFormat('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 4 }).format(n);
</script>

<template>
    <Head title="Panel Admin - Grúas Satélite" />

    <div class="p-6 md:p-8 max-w-6xl mx-auto">
        <!-- Encabezado -->
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-zinc-900 dark:text-white">
                Panel de Administración
            </h1>
            <p class="text-zinc-500 dark:text-zinc-400 mt-1">
                Grúas Satélite C.A. · Sistema de consulta de vehículos
            </p>
        </div>

        <!-- Cards de estadísticas -->
        <div class="grid md:grid-cols-3 gap-5 mb-8">
            <!-- Total vehículos -->
            <div class="relative overflow-hidden bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-8 -mt-8"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-3">
                        <div class="bg-white/20 rounded-lg p-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-blue-100 text-sm font-medium">Vehículos registrados</p>
                    <p class="text-4xl font-bold mt-1">{{ totalVehiculos.toLocaleString('es-VE') }}</p>
                </div>
            </div>

            <!-- Tasa BCV -->
            <div class="relative overflow-hidden bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-8 -mt-8"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-3">
                        <div class="bg-white/20 rounded-lg p-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span v-if="tasaFuente === 'api_automatica'" class="text-xs bg-white/20 px-2 py-1 rounded-full">
                            Auto
                        </span>
                        <span v-else-if="tasaFuente === 'manual'" class="text-xs bg-white/20 px-2 py-1 rounded-full">
                            Manual
                        </span>
                    </div>
                    <p class="text-emerald-100 text-sm font-medium">Tasa BCV actual</p>
                    <p class="text-3xl font-bold mt-1">{{ formatearTasa(tasaBcv) }} Bs/$</p>
                    <p v-if="tasaFecha" class="text-emerald-100 text-xs mt-1">{{ tasaFecha }}</p>
                </div>
            </div>

            <!-- WhatsApp -->
            <div class="relative overflow-hidden bg-gradient-to-br from-violet-500 to-violet-700 rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-8 -mt-8"></div>
                <div class="relative">
                    <div class="flex items-center justify-between mb-3">
                        <div class="bg-white/20 rounded-lg p-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-violet-100 text-sm font-medium">WhatsApp público</p>
                    <p class="text-xl font-bold mt-1 break-all">{{ whatsapp || 'No configurado' }}</p>
                </div>
            </div>
        </div>

        <!-- Acciones rápidas -->
        <h2 class="text-lg font-semibold text-zinc-900 dark:text-white mb-4">Acciones rápidas</h2>

        <div class="grid md:grid-cols-2 gap-4">
            <!-- Consultar -->
            <Link href="/admin/consultar" class="group relative overflow-hidden bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 hover:border-purple-500 hover:shadow-lg transition-all">
                <div class="flex items-start gap-4">
                    <div class="bg-purple-100 dark:bg-purple-950 text-purple-600 dark:text-purple-400 rounded-lg p-3 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-zinc-900 dark:text-white">Consultar Deuda</h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                            Buscar por placa o serial y ver la deuda completa del vehículo
                        </p>
                    </div>
                </div>
            </Link>

            <!-- Importar -->
            <Link href="/admin/importar" class="group relative overflow-hidden bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 hover:border-orange-500 hover:shadow-lg transition-all">
                <div class="flex items-start gap-4">
                    <div class="bg-orange-100 dark:bg-orange-950 text-orange-600 dark:text-orange-400 rounded-lg p-3 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-zinc-900 dark:text-white">Importar Excel</h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                            Subir el listado actualizado de vehículos depositados
                        </p>
                    </div>
                </div>
            </Link>

            <!-- Tasa BCV -->
            <Link href="/admin/tasa-bcv" class="group relative overflow-hidden bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 hover:border-emerald-500 hover:shadow-lg transition-all">
                <div class="flex items-start gap-4">
                    <div class="bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 rounded-lg p-3 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-zinc-900 dark:text-white">Actualizar Tasa BCV</h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                            Consultar automáticamente o cargar la tasa manualmente
                        </p>
                    </div>
                </div>
            </Link>

            <!-- WhatsApp -->
            <Link href="/admin/whatsapp" class="group relative overflow-hidden bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-5 hover:border-blue-500 hover:shadow-lg transition-all">
                <div class="flex items-start gap-4">
                    <div class="bg-blue-100 dark:bg-blue-950 text-blue-600 dark:text-blue-400 rounded-lg p-3 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-zinc-900 dark:text-white">Cambiar WhatsApp</h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">
                            Actualizar el número de contacto público del sitio
                        </p>
                    </div>
                </div>
            </Link>
        </div>

        <!-- Última importación -->
        <div v-if="ultimaImportacion" class="mt-8 p-4 bg-zinc-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-lg flex items-center gap-3 text-sm">
            <svg class="w-5 h-5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-zinc-600 dark:text-zinc-400">
                Última importación: <strong>{{ ultimaImportacion.total_registros.toLocaleString('es-VE') }} registros</strong>
                el {{ new Date(ultimaImportacion.created_at).toLocaleString('es-VE') }}
            </span>
        </div>
    </div>
</template>