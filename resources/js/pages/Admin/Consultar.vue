<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

const form = useForm({
    termino: '',
});

const flash = (): any => (usePage().props.flash as any) ?? {};
</script>

<template>
    <Head title="Consultar Deuda" />

    <div class="p-4 md:p-8 max-w-3xl mx-auto">
        <Link
            href="/admin"
            class="inline-flex items-center gap-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 hover:border-blue-500 hover:shadow-md text-zinc-700 dark:text-zinc-300 hover:text-blue-600 dark:hover:text-blue-400 font-medium px-4 py-2 rounded-lg transition-all group text-sm md:text-base"
        >
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Volver al panel
        </Link>

        <h1 class="text-2xl md:text-3xl font-bold mt-4 md:mt-6 mb-2 text-zinc-900 dark:text-white">Consultar Deuda</h1>
        <p class="text-sm md:text-base text-zinc-500 dark:text-zinc-400 mb-6 md:mb-8">
            Busque por placa o serial. Se mostrará el cálculo completo con días depositados y deuda en dólares y bolívares.
        </p>

        <div v-if="flash().error" class="mb-6 p-4 bg-red-50 dark:bg-red-950 border border-red-200 dark:border-red-900 rounded-lg flex items-start gap-3">
            <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
            <p class="text-red-800 dark:text-red-200 text-sm md:text-base">{{ flash().error }}</p>
        </div>

        <div class="bg-gradient-to-br from-purple-600 to-purple-800 rounded-xl p-5 md:p-8 text-white shadow-lg mb-6">
            <div class="flex items-center gap-3 md:gap-4 mb-4">
                <div class="bg-white/20 rounded-lg p-2 md:p-3">
                    <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl md:text-2xl font-bold">Buscar Vehículo</h2>
                    <p class="text-purple-100 text-xs md:text-sm">Ingrese placa o serial para ver la deuda</p>
                </div>
            </div>

            <form @submit.prevent="form.post('/admin/consultar')" class="space-y-4 mt-4 md:mt-6">
                <div>
                    <label class="block text-sm font-medium mb-2 text-purple-100">
                        Placa o Serial de Carrocería
                    </label>
                    <input
                        v-model="form.termino"
                        type="text"
                        placeholder="Ej: 571-DBZ o FJ45-949544"
                        class="w-full px-4 py-3 border border-white/30 rounded-lg text-zinc-900 bg-white focus:ring-2 focus:ring-white focus:border-transparent uppercase text-base md:text-lg font-medium"
                        autofocus
                    />
                    <p v-if="form.errors.termino" class="text-red-200 text-sm mt-1">{{ form.errors.termino }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-white text-purple-700 hover:bg-purple-50 disabled:bg-zinc-300 disabled:text-zinc-500 px-6 py-3 rounded-lg font-bold text-base md:text-lg transition"
                >
                    {{ form.processing ? 'Consultando...' : '🔍 Buscar y Calcular' }}
                </button>
            </form>
        </div>

        <div class="bg-blue-50 dark:bg-blue-950 border border-blue-200 dark:border-blue-900 rounded-lg p-3 md:p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
            </svg>
            <div class="text-xs md:text-sm text-blue-900 dark:text-blue-100">
                <p class="font-medium">Esta consulta es solo para uso interno</p>
                <p class="mt-1 opacity-80">El público que use el buscador del sitio no verá el cálculo de la deuda. Solo verá los datos básicos del vehículo y el botón de WhatsApp.</p>
            </div>
        </div>
    </div>
</template>