<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';

const props = defineProps<{ whatsapp: string }>();

const form = useForm({
    whatsapp: props.whatsapp,
});

const flash = (): any => (usePage().props.flash as any) ?? {};
</script>

<template>
    <Head title="Cambiar WhatsApp" />

    <div class="p-4 md:p-8 max-w-2xl mx-auto">
        <Link
            href="/admin"
            class="inline-flex items-center gap-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 hover:border-blue-500 hover:shadow-md text-zinc-700 dark:text-zinc-300 hover:text-blue-600 dark:hover:text-blue-400 font-medium px-4 py-2 rounded-lg transition-all group text-sm md:text-base"
        >
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Volver al panel
        </Link>

        <h1 class="text-2xl md:text-3xl font-bold mt-4 md:mt-6 mb-2 text-zinc-900 dark:text-white">Número de WhatsApp</h1>
        <p class="text-sm md:text-base text-zinc-500 dark:text-zinc-400 mb-6 md:mb-8">
            Este número es el que verá el público al consultar un vehículo. Todas las consultas sobre pagos, situación legal y retiro serán canalizadas a este número.
        </p>

        <div v-if="flash().success" class="mb-6 p-3 md:p-4 bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-900 rounded-lg flex items-start gap-3">
            <svg class="w-5 h-5 text-green-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <p class="text-green-800 dark:text-green-200 text-sm md:text-base">{{ flash().success }}</p>
        </div>

        <div class="bg-gradient-to-br from-violet-500 to-violet-700 rounded-xl p-5 md:p-6 text-white shadow-lg mb-6">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <p class="text-violet-100 text-xs md:text-sm font-medium">Número actual</p>
                    <p class="text-2xl md:text-3xl font-bold mt-2 break-all">{{ whatsapp || 'No configurado' }}</p>
                </div>
                <svg class="w-12 h-12 md:w-16 md:h-16 text-white/30 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl p-4 md:p-6">
            <h3 class="font-semibold text-sm md:text-base text-zinc-900 dark:text-white mb-1">Cambiar número</h3>
            <p class="text-xs md:text-sm text-zinc-500 dark:text-zinc-400 mb-4">
                Ingrese el número con código de país, sin el símbolo +, sin espacios ni guiones.
            </p>

            <form @submit.prevent="form.post('/admin/whatsapp')" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-2 text-zinc-700 dark:text-zinc-300">
                        Número de WhatsApp
                    </label>
                    <input
                        v-model="form.whatsapp"
                        type="text"
                        placeholder="584128669913"
                        class="w-full px-4 py-2.5 border border-zinc-300 dark:border-zinc-700 rounded-lg text-zinc-900 dark:text-white bg-white dark:bg-zinc-950 focus:ring-2 focus:ring-violet-500 focus:border-transparent font-mono"
                    />
                    <p class="text-xs text-zinc-500 mt-1 break-all">Ejemplo Venezuela: 58 + 412 + 8669913 → <code>584128669913</code></p>
                    <p v-if="form.errors.whatsapp" class="text-red-600 text-sm mt-1">{{ form.errors.whatsapp }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full md:w-auto bg-violet-600 hover:bg-violet-700 disabled:bg-zinc-400 text-white px-6 py-2.5 rounded-lg font-medium transition"
                >
                    {{ form.processing ? 'Guardando...' : 'Guardar número' }}
                </button>
            </form>
        </div>
    </div>
</template>