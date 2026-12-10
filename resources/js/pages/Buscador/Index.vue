<script setup lang="ts">
import { Head, useForm, usePage, Link } from '@inertiajs/vue3';
import { computed, ref, onMounted, defineAsyncComponent } from 'vue';

const VuePdfEmbed = defineAsyncComponent(() => import('vue-pdf-embed'));

defineProps<{
    whatsapp: string;
    tasaBcv: number;
    documentos: Array<{ id: number; titulo: string; ruta_pdf: string; fecha_publicacion: string }>;
    vehiculos: any;
    entregados: any;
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
const tabActiva = ref('depositados');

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
        <!-- LISTA DE VEHÍCULOS CON PESTAÑAS            -->
        <!-- ========================================== -->
        <div class="w-full max-w-7xl mt-12 md:mt-16">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-200">
                
                <!-- TABS DE SELECCIÓN -->
                <div class="flex border-b border-slate-200 bg-slate-50">
                    <button 
                        @click="tabActiva = 'depositados'"
                        class="flex-1 py-4 text-center font-bold text-lg transition-colors"
                        :class="tabActiva === 'depositados' ? 'bg-white text-blue-600 border-b-4 border-blue-600' : 'text-slate-500 hover:bg-slate-100'"
                    >
                        🚗 Vehículos Depositados
                    </button>
                    <button 
                        @click="tabActiva = 'entregados'"
                        class="flex-1 py-4 text-center font-bold text-lg transition-colors"
                        :class="tabActiva === 'entregados' ? 'bg-white text-emerald-600 border-b-4 border-emerald-600' : 'text-slate-500 hover:bg-slate-100'"
                    >
                        ✅ Vehículos Entregados
                    </button>
                </div>

                <!-- Cabecera de la tabla -->
                <div class="p-6 bg-white border-b border-slate-200 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">
                            {{ tabActiva === 'depositados' ? 'Listado de Vehículos Depositados' : 'Listado de Vehículos Entregados' }}
                        </h2>
                        <p class="text-slate-500 text-sm mt-1">Consulta pública de unidades</p>
                    </div>
                    <span class="bg-blue-50 text-blue-700 border border-blue-100 text-sm font-bold px-4 py-1.5 rounded-full">
                        Total: {{ tabActiva === 'depositados' ? (vehiculos?.total || 0) : (entregados?.total || 0) }} registros
                    </span>
                </div>

                <!-- Tabla -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-max">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider border-b border-slate-200">
                                <th class="py-4 px-3 font-bold">N°</th>
                                <th class="py-4 px-3 font-bold">Placa</th>
                                <th class="py-4 px-3 font-bold">Serial Carrocería</th>
                                <th class="py-4 px-3 font-bold">Marca / Modelo</th>
                                <th class="py-4 px-2 font-bold text-center">Año</th>
                                <th class="py-4 px-2 font-bold text-center">Ingreso</th>
                                <th class="py-4 px-2 font-bold">Color</th>
                                <th class="py-4 px-3 font-bold">Motivo</th>
                                <th class="py-4 px-3 font-bold min-w-[130px]">A la Orden De</th>
                                <th class="py-4 px-3 font-bold text-center">Expediente</th>
                                <th class="py-4 px-3 font-bold text-center min-w-[100px]">Estatus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template v-if="(tabActiva === 'depositados' ? vehiculos?.data : entregados?.data)">
                                <tr v-for="(v, index) in (tabActiva === 'depositados' ? vehiculos.data : entregados.data)" :key="index" class="hover:bg-slate-50 transition-colors duration-150">
                                    
                                    <!-- Número de Registro -->
                                    <td class="py-3 px-3 align-top">
                                        <span class="text-slate-600 text-xs md:text-sm font-medium">{{ v.numero_registro || '-' }}</span>
                                    </td>

                                    <!-- Placa -->
                                    <td class="py-3 px-3 align-top">
                                        <span class="inline-block bg-slate-100 text-slate-800 font-mono font-bold px-2 py-1 rounded border border-slate-300 text-[11px] md:text-xs whitespace-nowrap">
                                            {{ v.placa || 'S/PLACAS' }}
                                        </span>
                                    </td>
                                    
                                    <!-- Serial Carrocería -->
                                    <td class="py-3 px-3 align-top">
                                        <span class="text-slate-700 font-mono text-[11px] md:text-xs">{{ v.serial_carroceria || '-' }}</span>
                                    </td>

                                    <!-- Marca y Modelo -->
                                    <td class="py-3 px-3 text-slate-700 text-xs align-top">
                                        <span class="font-medium">{{ v.marca || '-' }}</span><br>
                                        <span class="text-slate-500 text-[10px]">{{ v.modelo || '-' }}</span>
                                    </td>
                                    
                                    <!-- Año -->
                                    <td class="py-3 px-2 text-slate-600 text-xs text-center align-top">{{ v.anio || '-' }}</td>
                                    
                                    <!-- Ingreso (Fecha) -->
                                    <td class="py-3 px-2 text-slate-600 text-xs text-center align-top whitespace-nowrap">
                                       {{ v.ingreso_formateado || '-' }}
                                    </td>
                                    
                                    <!-- Color -->
                                    <td class="py-3 px-2 text-slate-600 text-xs capitalize align-top">{{ v.color || '-' }}</td>
                                    
                                    <!-- Motivo -->
                                    <td class="py-3 px-3 text-slate-600 text-xs align-top">
                                        {{ v.motivo || '-' }}
                                    </td>
                                    
                                    <!-- A la Orden De -->
                                    <td class="py-3 px-3 text-slate-600 text-xs align-top">
                                        {{ v.a_orden_de || '-' }}
                                    </td>

                                    <!-- Expediente -->
                                    <td class="py-3 px-3 text-slate-600 text-xs text-center align-top">
                                        {{ v.expediente || '-' }}
                                    </td>

                                    <!-- Estatus -->
                                    <td class="py-3 px-3 text-center align-top">
                                        <span v-if="v.estado_publico === 'Entregado' || tabActiva === 'entregados'" class="inline-flex items-center justify-center gap-1.5 bg-slate-100 text-slate-600 border border-slate-300 text-[10px] font-bold px-2 py-1 rounded-md uppercase tracking-wide whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 bg-slate-400 rounded-full"></span>
                                            Entregado
                                        </span>
                                        <span v-else class="inline-flex items-center justify-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold px-2 py-1 rounded-md uppercase tracking-wide whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                            Depositado
                                        </span>
                                    </td>
                                </tr>
                            </template>
                            <!-- Si no hay datos -->
                            <tr v-if="!(tabActiva === 'depositados' ? vehiculos?.data?.length : entregados?.data?.length)">
                                <td colspan="11" class="py-10 text-center text-slate-500">No hay vehículos registrados en este listado.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="p-5 bg-white border-t border-slate-200 flex flex-wrap justify-center gap-1.5">
                    <template v-for="(link, i) in (tabActiva === 'depositados' ? vehiculos?.links : entregados?.links)" :key="i">
                        <Link 
                            v-if="link.url" 
                            :href="link.url" 
                            class="min-w-[36px] h-9 flex items-center justify-center px-3 text-sm font-medium rounded-full transition-all duration-200"
                            :class="link.active ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 hover:border-slate-300'"
                            preserve-scroll
                        >
                            <span v-html="link.label"></span>
                        </Link>
                        <span 
                            v-else 
                            class="min-w-[36px] h-9 flex items-center justify-center px-3 text-sm font-medium rounded-full bg-slate-50 text-slate-400 cursor-not-allowed border border-transparent"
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