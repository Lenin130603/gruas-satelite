<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps<{
    whatsapp: string;
    tasaBcv: number;
}>();

const form = useForm({
    termino: '',
});

const enviar = () => {
    form.post('/buscar');
};

const flashError = computed(() => (usePage().props.flash as any)?.error ?? null);
</script>

<template>
    <Head title="Consulta de Vehículos - Grúas Satélite" />

    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center p-4">
        <div class="w-full max-w-2xl">
            <!-- LOGO -->
            <div class="flex justify-center mb-6">
                <img
                    src="/images/logo.png"
                    alt="Grúas Satélite C.A."
                    class="h-20 md:h-24 w-auto"
                />
            </div>

            <div class="text-center mb-8">
                <p class="text-slate-300 text-lg">
                    Consulta de vehículos depositados
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl p-8">
                <!-- Alerta de error (throttle o no encontrado) -->
                <div v-if="flashError" class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    <p class="text-red-700 font-medium">{{ flashError }}</p>
                </div>

                <form @submit.prevent="enviar" class="space-y-6">
                    <div>
                        <label for="termino" class="block text-sm font-medium text-slate-700 mb-2">
                            Placa o Serial de Carrocería
                        </label>
                        <input
                            id="termino"
                            v-model="form.termino"
                            type="text"
                            placeholder="Ej: 571-DBZ o FJ45-949544"
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg uppercase text-slate-900 bg-white placeholder:text-slate-400"
                            autocomplete="off"
                            autofocus
                        />
                        <p v-if="form.errors.termino" class="mt-2 text-sm text-red-600">
                            {{ form.errors.termino }}
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-slate-400 text-white font-semibold py-3 px-6 rounded-lg transition text-lg"
                    >
                        {{ form.processing ? 'Buscando...' : 'Buscar Vehículo' }}
                    </button>
                </form>
            </div>

            <div class="mt-6 text-center text-sm text-slate-400">
                <p>Si necesita información adicional, comuníquese por WhatsApp</p>
                <p v-if="tasaBcv > 0" class="mt-1">Tasa BCV del día: {{ tasaBcv }} Bs/$</p>
            </div>
        </div>
    </div>
</template>