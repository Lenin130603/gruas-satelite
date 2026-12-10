<script setup lang="ts">
import { Head, useForm, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

// Para mostrar mensajes de éxito o error
const flash = computed(() => (usePage().props.flash as any) ?? {});

const form = useForm({
    archivo: null as File | null,
});

const onFileChange = (e: Event) => {
    const target = e.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        form.archivo = target.files[0];
    } else {
        form.archivo = null;
    }
};

const submit = () => {
    form.post('/admin/importar-entregados', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Importar Entregados" />

    <div class="p-4 md:p-8 max-w-3xl mx-auto">
        <!-- Botón Volver -->
        <Link href="/admin" class="inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 mb-6 transition-colors font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Volver al panel principal
        </Link>

        <h1 class="text-2xl md:text-3xl font-bold mb-2 text-zinc-900 dark:text-white">Importar Vehículos Entregados</h1>
        <p class="text-sm md:text-base text-zinc-500 dark:text-zinc-400 mb-8">
            Sube el archivo Excel con el listado de salidas. <strong>Atención:</strong> Esto reemplazará los datos de entregados actuales.
        </p>

        <!-- Mensajes de Alerta -->
        <div v-if="flash.success" class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-700 font-medium">
            {{ flash.success }}
        </div>
        <div v-if="flash.error" class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 font-medium">
            {{ flash.error }}
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-6 shadow-sm">
            <form @submit.prevent="submit" class="space-y-6">
                
                <!-- Zona de subida de archivo MEJORADA -->
                <div class="border-2 border-dashed border-zinc-300 dark:border-zinc-700 rounded-xl p-8 text-center hover:bg-slate-50 dark:hover:bg-zinc-800/50 transition-colors relative">
                    
                    <!-- Input oculto -->
                    <input 
                        type="file" 
                        id="file-upload"
                        accept=".xlsx, .xls, .csv" 
                        @change="onFileChange"
                        class="hidden" 
                    />

                    <svg class="w-12 h-12 text-zinc-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>

                    <!-- Botón estilizado conectado al input -->
                    <label 
                        for="file-upload" 
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-lg cursor-pointer transition-colors shadow-md"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13l-3 3m0 0l-3-3m3 3V8m0 13a9 9 0 110-18 9 9 0 010 18z" /></svg>
                        Seleccionar archivo Excel
                    </label>
                    
                    <!-- Muestra el nombre del archivo si ya se seleccionó uno -->
                    <div v-if="form.archivo" class="mt-4 text-sm font-medium text-emerald-600 dark:text-emerald-400">
                        ✅ Archivo seleccionado: {{ form.archivo.name }}
                    </div>
                    <div v-else class="mt-4 text-sm text-zinc-500 dark:text-zinc-400">
                        Ningún archivo seleccionado (Formatos: .xlsx, .xls, .csv)
                    </div>
                </div>

                <div v-if="form.errors.archivo" class="text-red-500 text-sm font-medium">{{ form.errors.archivo }}</div>

                <!-- Botón de Importar -->
                <button 
                    type="submit" 
                    :disabled="!form.archivo || form.processing"
                    class="w-full bg-teal-600 hover:bg-teal-700 disabled:bg-slate-400 dark:disabled:bg-zinc-700 text-white font-semibold py-3 rounded-lg transition text-lg flex justify-center items-center gap-2"
                >
                    <svg v-if="form.processing" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    {{ form.processing ? 'Importando registros...' : 'Importar Listado de Entregados' }}
                </button>
            </form>
        </div>
    </div>
</template>