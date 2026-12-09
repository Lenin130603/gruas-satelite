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
    estado_publico: string;
}

defineProps<{
    vehiculo: Vehiculo;
    whatsapp: string;
    linkWhatsapp: string | null;
}>();
</script>

<template>
    <Head :title="`Resultado - ${vehiculo.placa}`" />

    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 py-6 md:py-8 px-4">
        <div class="max-w-3xl mx-auto">
            <!-- Logo pequeño -->
            <div class="flex justify-center mb-4 md:mb-6">
                <img
                    src="/images/logo.png"
                    alt="Grúas Satélite C.A."
                    class="h-12 md:h-16 w-auto"
                />
            </div>

            <!-- Botón mejorado "Nueva búsqueda" -->
            <div class="mb-4 md:mb-6 flex justify-center">
                <Link
                    href="/"
                    class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white font-medium px-4 md:px-5 py-2 md:py-2.5 rounded-full backdrop-blur-sm border border-white/20 transition-all hover:scale-105 text-sm md:text-base"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Nueva búsqueda
                </Link>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="bg-green-600 text-white p-4 md:p-6">
                    <h2 class="text-xl md:text-2xl font-bold">✓ Vehículo Encontrado</h2>
                    <p class="text-green-100 text-sm md:text-base mt-1">{{ vehiculo.estado_publico }}</p>
                </div>

                <div class="p-4 md:p-8 space-y-5 md:space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        <div>
                            <p class="text-xs md:text-sm text-slate-500 uppercase">Placa</p>
                            <p class="text-xl md:text-2xl font-bold text-slate-900 break-all">{{ vehiculo.placa }}</p>
                        </div>
                        <div>
                            <p class="text-xs md:text-sm text-slate-500 uppercase">Serial</p>
                            <p class="text-base md:text-lg font-semibold text-slate-900 break-all">{{ vehiculo.serial_carroceria || 'N/D' }}</p>
                        </div>
                        <div>
                            <p class="text-xs md:text-sm text-slate-500 uppercase">Marca / Modelo</p>
                            <p class="text-base md:text-lg font-semibold text-slate-900">{{ vehiculo.marca }} {{ vehiculo.modelo }}</p>
                        </div>
                        <div>
                            <p class="text-xs md:text-sm text-slate-500 uppercase">Año / Color</p>
                            <p class="text-base md:text-lg font-semibold text-slate-900">{{ vehiculo.anio || 'N/D' }} · {{ vehiculo.color }}</p>
                        </div>
                        <div>
                            <p class="text-xs md:text-sm text-slate-500 uppercase">Clase</p>
                            <p class="text-base md:text-lg font-semibold text-slate-900">{{ vehiculo.clase }}</p>
                        </div>
                        <div>
                            <p class="text-xs md:text-sm text-slate-500 uppercase">Ingreso</p>
                            <p class="text-base md:text-lg font-semibold text-slate-900">{{ vehiculo.ingreso }}</p>
                        </div>
                    </div>

                    <div v-if="linkWhatsapp" class="border-t pt-5 md:pt-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 md:p-4 mb-4">
                            <p class="text-blue-900 font-medium text-center text-sm md:text-base">
                                Para conocer el monto total a pagar, el tiempo depositado y cualquier condición legal, comuníquese por WhatsApp.
                            </p>
                        </div>
                        <a
                            :href="linkWhatsapp"
                            target="_blank"
                            rel="noopener"
                            class="block w-full bg-green-600 hover:bg-green-700 text-white text-center font-semibold py-3 md:py-4 px-6 rounded-lg transition text-base md:text-lg"
                        >
                            💬 Consultar deuda por WhatsApp
                        </a>
                        <p class="text-xs text-slate-500 mt-3 text-center">
                            El monto mostrado será confirmado por el operador a través de WhatsApp.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Pie con marca -->
            <div class="mt-6 md:mt-8 text-center text-xs text-slate-500">
                <p>© {{ new Date().getFullYear() }} Grúas Satélite C.A. - Mérida, Venezuela</p>
            </div>
        </div>
    </div>
</template>