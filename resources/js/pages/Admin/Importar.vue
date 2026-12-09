<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps<{
    ultimaImportacion: {
        archivo: string;
        total_registros: number;
        total_errores: number;
        created_at: string;
    } | null;
}>();

const form = useForm({
    archivo: null as File | null,
});

const nombreArchivo = ref<string>('');

const seleccionarArchivo = (e: Event) => {
    const target = e.target as HTMLInputElement;
    const file = target.files?.[0] ?? null;
    form.archivo = file;
    nombreArchivo.value = file?.name ?? '';
};

const enviar = () => {
    form.post('/admin/importar', {
        forceFormData: true,
    });
};

const flash = (): any => (usePage().props.flash as any) ?? {};
</script>

<template>
    <Head title="Importar Excel" />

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

        <h1 class="text-2xl md:text-3xl font-bold mt-4 md:mt-6 mb-2 text-zinc-900 dark:text-white">Importar Base de Datos</h1>
        <p class="text-sm md:text-base text-zinc-500 dark:text-zinc-400 mb-6 md:mb-8">
            Suba el archivo Excel con el listado actualizado de vehículos depositados. Se reemplazará toda la base de datos actual.
        </p>

        <div v-if="flash().success" class="mb-6 p-3 md:p-4 bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-900 rounded-lg flex items-start gap-3">
            <svg class="w-5 h-5 text-green-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <p class="text-green-800 dark:text-green-200 text-sm md:text-base">{{ flash().success }}</p>
        </div>

        <div v-if="flash().error" class="mb-6 p-3 md:p-4 bg-red-50 dark:bg-red-950 border border-red-200 dark:border-red-900 rounded-lg flex items-start gap-3">
            <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
            <p class="text-red-800 dark:text-red-200 text-sm md:text-base">{{ flash().error }}</p>
        </div>

        <div v-if="ultimaImportacion" class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl p-5 md:p-6 text-white shadow-lg mb-6">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <p class="text-blue-100 text-xs md:text-sm font-medium">Última importación</p>
                    <p class="text-2xl md:text-3xl font-bold mt-1">{{ ultimaImportacion.total_registros.toLocaleString('es-VE') }} registros</p>
                    <p class="text-blue-100 text-xs md:text-sm mt-1 break-all">
                        {{ ultimaImportacion.archivo }} · {{ new Date(ultimaImportacion.created_at).toLocaleString('es-VE') }}
                    </p>
                    <p v-if="ultimaImportacion.total_errores > 0" class="text-yellow-200 text-xs md:text-sm mt-2">
                        ⚠️ {{ ultimaImportacion.total_errores }} errores en la última importación
                    </p>
                </div>
                <svg class="w-12 h-12 md:w-16 md:h-16 text-white/30 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-4 md:p-6">
            <h3 class="font-semibold text-zinc-900 dark:text-white mb-1">Subir archivo Excel</h3>
            <p class="text-xs md:text-sm text-zinc-500 dark:text-zinc-400 mb-4 md:mb-6">
                Formato aceptado: .xlsx o .xls, máximo 10 MB.
            </p>

            <form @submit.prevent="enviar" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-2 text-zinc-700 dark:text-zinc-300">
                        Archivo Excel
                    </label>
                    <div class="relative border-2 border-dashed border-zinc-300 dark:border-zinc-700 rounded-lg p-5 md:p-8 text-center hover:border-orange-500 transition-colors bg-zinc-50 dark:bg-zinc-950">
                        <input
                            type="file"
                            accept=".xlsx,.xls"
                            @change="seleccionarArchivo"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                        />
                        <div v-if="!nombreArchivo">
                            <svg class="w-10 h-10 md:w-12 md:h-12 mx-auto text-zinc-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="text-zinc-600 dark:text-zinc-400 font-medium text-sm md:text-base">Haga clic o arrastre el archivo aquí</p>
                            <p class="text-zinc-500 text-xs md:text-sm mt-1">.xlsx, .xls (máx 10 MB)</p>
                        </div>
                        <div v-else class="flex items-center justify-center gap-3">
                            <svg class="w-6 h-6 md:w-8 md:h-8 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div class="text-left min-w-0">
                                <p class="font-medium text-sm md:text-base text-zinc-900 dark:text-white break-all">{{ nombreArchivo }}</p>
                                <p class="text-xs text-zinc-500">Listo para importar</p>
                            </div>
                        </div>
                    </div>
                    <p v-if="form.errors.archivo" class="text-red-600 text-sm mt-2">{{ form.errors.archivo }}</p>
                </div>

                <div class="bg-amber-50 dark:bg-amber-950 border border-amber-200 dark:border-amber-800 rounded-lg p-3 md:p-4 flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div class="text-xs md:text-sm text-amber-900 dark:text-amber-100">
                        <p class="font-semibold">Acción irreversible</p>
                        <p class="mt-1 opacity-90">Esta acción reemplazará TODOS los vehículos actuales. Asegúrese de que el archivo tenga el formato correcto antes de continuar.</p>
                    </div>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing || !form.archivo"
                    class="w-full bg-orange-600 hover:bg-orange-700 disabled:bg-zinc-400 disabled:cursor-not-allowed text-white px-6 py-3 rounded-lg font-bold text-base md:text-lg transition"
                >
                    {{ form.processing ? '⏳ Importando...' : '📥 Importar vehículos' }}
                </button>
            </form>
        </div>
    </div>
</template>