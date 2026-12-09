<script setup lang="ts">
import { Head, Link, useForm, usePage, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    tasaActual: number;
    fechaActual: string;
    fuenteActual: string;
}>();

const form = useForm({
    tasa: props.tasaActual || '',
});

const actualizando = ref(false);

const actualizarAutomatico = () => {
    actualizando.value = true;
    router.post('/admin/tasa-bcv/actualizar', {}, {
        onFinish: () => {
            actualizando.value = false;
        },
    });
};

const flash = (): any => (usePage().props.flash as any) ?? {};
</script>

<template>
    <Head title="Tasa BCV" />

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

        <h1 class="text-2xl md:text-3xl font-bold mt-4 md:mt-6 mb-2 text-zinc-900 dark:text-white">Tasa BCV</h1>
        <p class="text-sm md:text-base text-zinc-500 dark:text-zinc-400 mb-6 md:mb-8">
            El sistema consulta la tasa automáticamente cada mañana a las 8:00 AM.
            También puede actualizarla manualmente si es necesario.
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

        <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-xl p-5 md:p-6 text-white shadow-lg mb-6">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <p class="text-emerald-100 text-xs md:text-sm font-medium">Tasa actual</p>
                    <p class="text-3xl md:text-4xl font-bold mt-2 break-all">{{ tasaActual }} Bs/$</p>
                    <p class="text-emerald-100 text-xs md:text-sm mt-2">
                        {{ fechaActual || 'Sin fecha' }}
                        <span v-if="fuenteActual === 'api_automatica'" class="ml-2 bg-white/20 px-2 py-0.5 rounded text-xs">Automática</span>
                        <span v-else-if="fuenteActual === 'manual'" class="ml-2 bg-white/20 px-2 py-0.5 rounded text-xs">Manual</span>
                    </p>
                </div>
                <svg class="w-12 h-12 md:w-16 md:h-16 text-white/30 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-4 md:p-6 mb-6">
            <div class="flex flex-col md:flex-row items-start gap-4">
                <div class="bg-blue-100 dark:bg-blue-950 text-blue-600 dark:text-blue-400 rounded-lg p-2 md:p-3 shrink-0">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-sm md:text-base text-zinc-900 dark:text-white">Actualización automática</h3>
                    <p class="text-xs md:text-sm text-zinc-500 dark:text-zinc-400 mt-1 mb-4">
                        Consulta la tasa BCV desde una API pública. Recomendado usarla cuando el sistema no haya actualizado por sí solo.
                    </p>
                    <button
                        @click="actualizarAutomatico"
                        :disabled="actualizando"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 disabled:bg-zinc-400 text-white px-4 md:px-5 py-2 rounded-lg font-medium transition text-sm md:text-base"
                    >
                        <svg v-if="actualizando" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        {{ actualizando ? 'Consultando...' : 'Consultar tasa ahora' }}
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-4 md:p-6">
            <h3 class="font-semibold text-sm md:text-base text-zinc-900 dark:text-white mb-1">Actualización manual</h3>
            <p class="text-xs md:text-sm text-zinc-500 dark:text-zinc-400 mb-4">
                Si la API no responde, puede ingresar la tasa manualmente.
            </p>

            <form @submit.prevent="form.post('/admin/tasa-bcv')" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-2 text-zinc-700 dark:text-zinc-300">
                        Tasa del día (Bs por USD)
                    </label>
                    <input
                        v-model="form.tasa"
                        type="number"
                        step="0.0001"
                        min="0.01"
                        placeholder="855.6625"
                        class="w-full px-4 py-2.5 border border-zinc-300 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-white bg-white dark:bg-zinc-950 focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                    />
                    <p v-if="form.errors.tasa" class="text-red-600 text-sm mt-1">{{ form.errors.tasa }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full md:w-auto bg-emerald-600 hover:bg-emerald-700 disabled:bg-zinc-400 text-white px-6 py-2.5 rounded-lg font-medium transition"
                >
                    {{ form.processing ? 'Guardando...' : 'Guardar tasa manual' }}
                </button>
            </form>
        </div>
    </div>
</template>