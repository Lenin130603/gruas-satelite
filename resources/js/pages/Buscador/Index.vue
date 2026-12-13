<script setup lang="ts">
import { Head, useForm, usePage, Link } from '@inertiajs/vue3';
import { computed, ref, onMounted, defineAsyncComponent } from 'vue';

const VuePdfEmbed = defineAsyncComponent(() => import('vue-pdf-embed'));

defineProps<{
    whatsapp: string;
    tasaBcv: number;
    documentos: Array<{ id: number; titulo: string; ruta_pdf: string; fecha_publicacion: string }>;
    vehiculos: any;
}>();

const form = useForm({
    termino: '',
});

const enviar = () => {
    form.post('/buscar');
};

const flashError = computed(() => (usePage().props.flash as any)?.error ?? null);
const pdfSeleccionado = ref<string | null>(null);
const isClient = ref(false);

onMounted(() => {
    isClient.value = true;
});
</script>

<template>
    <Head title="Consulta de Vehículos - Grúas Satélite" />

    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex flex-col items-center pt-10 pb-20 px-4">
        
        <!-- SECCIÓN DEL BUSCADOR -->
        <div class="w-full max-w-2xl">
            <div class="flex justify-center mb-4 md:mb-6">
                <img src="/images/logo.png" alt="Grúas Satélite C.A." class="h-16 md:h-24 w-auto" />
            </div>

            <div class="text-center mb-6 md:mb-8">
                <p class="text-slate-300 text-base md:text-lg">Consulta de vehículos depositados</p>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl p-5 md:p-8">
                <div v-if="flashError" class="mb-5 md:mb-6 p-3 md:p-4 bg-red-50 border border-red-200 rounded-lg flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    <p class="text-red-700 font-medium text-sm md:text-base">{{ flashError }}</p>
                </div>

                <form @submit.prevent="enviar" class="space-y-5 md:space-y-6">
                    <div>
                        <label for="termino" class="block text-sm font-medium text-slate-700 mb-2">Placa o Serial de Carrocería</label>
                        <input
                            id="termino"
                            v-model="form.termino"
                            type="text"
                            placeholder="Ej: 571-DBZ o FJ45-949544"
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base md:text-lg uppercase text-slate-900 bg-white placeholder:text-slate-400"
                            autocomplete="off"
                            autofocus
                        />
                        <p v-if="form.errors.termino" class="mt-2 text-sm text-red-600">{{ form.errors.termino }}</p>
                    </div>

                    <button type="submit" :disabled="form.processing" class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-slate-400 text-white font-semibold py-3 px-6 rounded-lg transition text-base md:text-lg">
                        {{ form.processing ? 'Buscando...' : 'Buscar Vehículo' }}
                    </button>
                </form>
            </div>

            <div class="mt-4 md:mt-6 text-center text-xs md:text-sm text-slate-400">
                <p v-if="tasaBcv > 0" class="mt-1">Tasa BCV del día: {{ tasaBcv }} Bs/$</p>
            </div>
        </div>

        <!-- SECCIÓN DE AVISOS JUDICIALES -->
        <div v-if="documentos && documentos.length > 0" class="w-full max-w-4xl mt-12 md:mt-16">
            <h2 class="text-xl md:text-2xl font-bold mb-6 text-white text-center flex items-center justify-center gap-2">
                📄 Comunicados Oficiales y Avisos Judiciales
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
                <div v-for="doc in documentos" :key="doc.id" class="bg-white rounded-xl shadow-lg p-5 flex flex-col justify-between border-t-4 border-blue-500 hover:-translate-y-1 transition-transform duration-200">
                    <div>
                        <span class="text-red-600 font-bold text-xs uppercase tracking-wider">PDF Oficial</span>
                        <h3 class="font-semibold text-slate-800 mt-2 leading-tight">{{ doc.titulo }}</h3>
                        <p class="text-sm text-slate-500 mt-2">Publicado: {{ doc.fecha_publicacion }}</p>
                    </div>
                    
                    <div class="mt-5 flex gap-2">
                        <button @click="pdfSeleccionado = '/storage/' + doc.ruta_pdf" class="flex-1 bg-blue-50 text-blue-700 font-medium py-2 rounded-lg hover:bg-blue-100 transition-colors text-sm flex items-center justify-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            Ver
                        </button>
                        <a :href="'/storage/' + doc.ruta_pdf" download class="flex-1 bg-slate-100 text-slate-700 font-medium py-2 rounded-lg hover:bg-slate-200 transition-colors text-sm flex items-center justify-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            Descargar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- LISTA ÚNICA DE VEHÍCULOS (AGRUPADA)        -->
        <!-- ========================================== -->
        <div class="w-full max-w-[95%] xl:max-w-7xl mt-12 md:mt-16">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
                
                <!-- Cabecera de la tabla -->
                <div class="p-6 bg-white border-b border-slate-200 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Listado General de Vehículos</h2>
                        <p class="text-slate-500 text-sm mt-1">Consulta pública de unidades depositadas y entregadas</p>
                    </div>
                    <span class="bg-blue-50 text-blue-700 border border-blue-100 text-sm font-bold px-4 py-1.5 rounded-full whitespace-nowrap">
                        Total: {{ vehiculos?.total || 0 }} registros
                    </span>
                </div>

                <!-- Contenedor de la tabla SIN SCROLL HORIZONTAL -->
                <div class="overflow-y-auto max-h-[75vh]">
                    <table class="w-full text-left border-collapse">
                        <!-- HEADER STICKY -->
                        <thead class="sticky top-0 bg-slate-100 z-10 shadow-sm">
                            <tr class="text-slate-600 text-[11px] uppercase tracking-wider border-b border-slate-300">
                                <th class="py-4 px-4 font-extrabold w-1/5">Vehículo</th>
                                <th class="py-4 px-4 font-extrabold w-1/6">Fechas</th>
                                <th class="py-4 px-4 font-extrabold w-1/5">Entrega / Retiro</th>
                                <th class="py-4 px-4 font-extrabold w-1/4">Detalles Judiciales</th>
                                <th class="py-4 px-4 font-extrabold text-center w-auto">Estatus</th>
                            </tr>
                        </thead>
                        
                        <tbody class="divide-y divide-slate-200">
                            <template v-if="vehiculos && vehiculos.data">
                                <tr v-for="(v, index) in vehiculos.data" :key="index" class="hover:bg-blue-50/40 transition-colors duration-150 odd:bg-white even:bg-slate-50/50">
                                    
                                    <!-- COLUMNA 1: VEHÍCULO -->
                                    <td class="py-4 px-4 align-top">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="text-slate-500 text-xs font-bold">#{{ v.numero_registro || '-' }}</span>
                                            <span class="inline-block bg-slate-800 text-white font-mono font-bold px-2 py-0.5 rounded text-[11px] shadow-sm">
                                                {{ v.placa || 'S/PLACAS' }}
                                            </span>
                                        </div>
                                        <div class="text-sm font-bold text-slate-800">{{ v.marca || '-' }} {{ v.modelo || '-' }}</div>
                                        <div class="text-xs text-slate-500 mt-0.5">
                                            Serial: <span class="font-mono">{{ v.serial_carroceria || '-' }}</span>
                                        </div>
                                        <div class="text-xs text-slate-500 mt-0.5">
                                            Año: {{ v.anio || '-' }} | Color: {{ v.color || '-' }}
                                        </div>
                                    </td>

                                    <!-- COLUMNA 2: FECHAS -->
                                    <td class="py-4 px-4 align-top">
                                        <div class="text-xs text-slate-500 uppercase tracking-wide mb-1">Ingreso</div>
                                        <div class="text-sm text-slate-800 font-medium mb-2">{{ v.ingreso_formateado || '-' }}</div>
                                        
                                        <div class="text-xs text-slate-500 uppercase tracking-wide mb-1">Salida</div>
                                        <div class="text-sm text-slate-800 font-medium">{{ v.salida_formateada || '-' }}</div>
                                    </td>

                                    <!-- COLUMNA 3: ENTREGA / RETIRO -->
                                    <td class="py-4 px-4 align-top">
                                        <div v-if="v.estado_publico === 'Entregado'">
                                            <div class="text-xs text-slate-500 uppercase tracking-wide mb-1">Entregado por</div>
                                            <div class="text-sm text-slate-800 font-medium mb-2">{{ v.quien_entrega || '-' }}</div>
                                            
                                            <div class="text-xs text-slate-500 uppercase tracking-wide mb-1">Retirado por</div>
                                            <div class="text-sm text-slate-800 font-medium">{{ v.quien_retira || '-' }}</div>
                                            <div class="text-xs text-slate-500 mt-1">C.I: {{ v.cedula || '-' }}</div>
                                        </div>
                                        <div v-else class="text-sm text-slate-400 italic mt-2">
                                            Vehículo aún en depósito
                                        </div>
                                    </td>

                                    <!-- COLUMNA 4: DETALLES JUDICIALES -->
                                    <td class="py-4 px-4 align-top">
                                        <div class="text-xs text-slate-500 uppercase tracking-wide mb-1">Motivo</div>
                                        <div class="text-sm text-slate-800 font-medium mb-2">{{ v.motivo || '-' }}</div>
                                        
                                        <div class="text-xs text-slate-500 uppercase tracking-wide mb-1">A la Orden De</div>
                                        <div class="text-sm text-slate-800 font-medium">{{ v.a_orden_de || '-' }}</div>
                                        
                                        <div class="text-xs text-slate-500 mt-2 uppercase tracking-wide mb-1">Expediente</div>
                                        <div class="text-sm text-slate-800 font-bold">{{ v.expediente || '-' }}</div>
                                    </td>

                                    <!-- COLUMNA 5: ESTATUS -->
                                    <td class="py-4 px-4 text-center align-middle">
                                        <span v-if="v.estado_publico === 'Entregado'" class="inline-flex items-center gap-1.5 bg-slate-200 text-slate-700 border border-slate-300 text-[11px] font-bold px-3 py-1.5 rounded-full shadow-sm">
                                            <span class="w-2 h-2 bg-slate-500 rounded-full"></span>
                                            ENTREGADO
                                        </span>
                                        <span v-else class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-800 border border-emerald-300 text-[11px] font-bold px-3 py-1.5 rounded-full shadow-sm">
                                            <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                                            DEPOSITADO
                                        </span>
                                    </td>
                                </tr>
                            </template>
                            <!-- Si no hay datos -->
                            <tr v-if="!vehiculos?.data?.length">
                                <td colspan="5" class="py-12 text-center text-slate-500 text-lg font-medium">
                                    No hay vehículos registrados en este momento.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="p-4 bg-slate-50 border-t border-slate-200 flex flex-wrap justify-center gap-1.5">
                    <template v-for="(link, i) in vehiculos?.links" :key="i">
                        <Link 
                            v-if="link.url" 
                            :href="link.url" 
                            class="min-w-[36px] h-9 flex items-center justify-center px-3 text-sm font-semibold rounded-lg transition-all duration-200"
                            :class="link.active ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-100'"
                            preserve-scroll
                        >
                            <span v-html="link.label"></span>
                        </Link>
                        <span 
                            v-else 
                            class="min-w-[36px] h-9 flex items-center justify-center px-3 text-sm font-semibold rounded-lg bg-slate-100 text-slate-400 cursor-not-allowed border border-transparent"
                            v-html="link.label"
                        ></span>
                    </template>
                </div>
            </div>
        </div>

        <!-- MODAL PARA VER EL PDF -->
        <div v-if="isClient && pdfSeleccionado" class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 p-4 md:p-8">
            <div class="bg-white rounded-xl w-full max-w-4xl h-[90vh] flex flex-col shadow-2xl overflow-hidden">
                <div class="p-4 border-b flex justify-between items-center bg-gray-50">
                    <h3 class="font-bold text-gray-700">Visor de Documento Oficial</h3>
                    <button @click="pdfSeleccionado = null" class="text-gray-500 hover:text-red-600 font-bold text-2xl leading-none">&times;</button>
                </div>
                <div class="flex-1 overflow-auto p-2 md:p-4 bg-gray-300 flex justify-center">
                    <VuePdfEmbed :source="pdfSeleccionado" class="w-full shadow-lg mx-auto" />
                </div>
            </div>
        </div>

    </div>
</template>