<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    queries: Array,
    stats: Object,
    statusFilter: String,
});

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);

const expandedQueries = ref({});

const toggleDetails = (id) => {
    expandedQueries.value[id] = !expandedQueries.value[id];
};

const filterByStatus = (status) => {
    router.get(route('dashboard'), status ? { status } : {}, { preserveScroll: true });
};

// Form structures for inline query editing
const queryForms = ref({});

const initForm = (query) => {
    if (!queryForms.value[query.id]) {
        queryForms.value[query.id] = {
            status: query.status,
            admin_notes: query.admin_notes || '',
        };
    }
};

const updateQuery = (id) => {
    const data = queryForms.value[id];
    router.patch(route('admin.queries.update', id), data, {
        preserveScroll: true,
        onSuccess: () => {
            // Success flash shows up automatically
        }
    });
};

const deleteQuery = (id) => {
    if (confirm('Are you absolutely sure you want to delete this client inquiry? This action cannot be undone.')) {
        router.delete(route('admin.queries.destroy', id), {
            preserveScroll: true,
        });
    }
};

// Helper for badges formatting
const getProjectTypeLabel = (type) => {
    switch (type) {
        case 'static': return 'Static Website';
        case 'dynamic': return 'Dynamic App';
        case 'ecommerce': return 'E-commerce';
        default: return 'Custom';
    }
};
</script>

<template>
    <Head title="Client Inquiries Board" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-bold leading-tight text-slate-100">
                Client Inquiry Board
            </h2>
        </template>

        <div class="py-12 bg-[#0b0f19]">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-8">
                
                <!-- Success Alert -->
                <div v-if="flashSuccess" class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 flex items-center space-x-3 shadow-md">
                    <i class="fa-solid fa-check-double text-xl"></i>
                    <span class="text-sm font-semibold">{{ flashSuccess }}</span>
                </div>

                <!-- Statistics Grid -->
                <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Total -->
                    <button @click="filterByStatus('')" class="glass-panel p-5 rounded-2xl border border-white/5 hover:border-indigo-500/30 transition-all text-left flex flex-col justify-between group">
                        <span class="text-xs font-semibold text-slate-400 group-hover:text-white transition-colors">Total Queries</span>
                        <div class="flex items-baseline justify-between mt-2 w-full">
                            <span class="text-2xl font-bold text-white">{{ stats.total }}</span>
                            <i class="fa-solid fa-inbox text-slate-600 group-hover:text-indigo-400 transition-colors"></i>
                        </div>
                    </button>

                    <!-- Pending -->
                    <button @click="filterByStatus('pending')" class="glass-panel p-5 rounded-2xl border border-white/5 hover:border-amber-500/30 transition-all text-left flex flex-col justify-between group">
                        <span class="text-xs font-semibold text-slate-400 group-hover:text-white transition-colors">Pending Review</span>
                        <div class="flex items-baseline justify-between mt-2 w-full">
                            <span class="text-2xl font-bold text-amber-400">{{ stats.pending }}</span>
                            <i class="fa-solid fa-hourglass-half text-slate-600 group-hover:text-amber-400 transition-colors"></i>
                        </div>
                    </button>

                    <!-- Contacted -->
                    <button @click="filterByStatus('contacted')" class="glass-panel p-5 rounded-2xl border border-white/5 hover:border-blue-500/30 transition-all text-left flex flex-col justify-between group">
                        <span class="text-xs font-semibold text-slate-400 group-hover:text-white transition-colors">Contacted Client</span>
                        <div class="flex items-baseline justify-between mt-2 w-full">
                            <span class="text-2xl font-bold text-blue-400">{{ stats.contacted }}</span>
                            <i class="fa-solid fa-phone-volume text-slate-600 group-hover:text-blue-400 transition-colors"></i>
                        </div>
                    </button>

                    <!-- In Progress -->
                    <button @click="filterByStatus('in_progress')" class="glass-panel p-5 rounded-2xl border border-white/5 hover:border-purple-500/30 transition-all text-left flex flex-col justify-between group">
                        <span class="text-xs font-semibold text-slate-400 group-hover:text-white transition-colors">In Development</span>
                        <div class="flex items-baseline justify-between mt-2 w-full">
                            <span class="text-2xl font-bold text-purple-400">{{ stats.in_progress }}</span>
                            <i class="fa-solid fa-code text-slate-600 group-hover:text-purple-400 transition-colors"></i>
                        </div>
                    </button>

                    <!-- Completed -->
                    <button @click="filterByStatus('completed')" class="glass-panel p-5 rounded-2xl border border-white/5 hover:border-emerald-500/30 transition-all text-left col-span-2 lg:col-span-1 flex flex-col justify-between group">
                        <span class="text-xs font-semibold text-slate-400 group-hover:text-white transition-colors">Completed Work</span>
                        <div class="flex items-baseline justify-between mt-2 w-full">
                            <span class="text-2xl font-bold text-emerald-400">{{ stats.completed }}</span>
                            <i class="fa-solid fa-circle-check text-slate-600 group-hover:text-emerald-400 transition-colors"></i>
                        </div>
                    </button>
                </div>

                <!-- Filter Controls -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <button @click="filterByStatus('')" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all" :class="!statusFilter ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/15' : 'bg-slate-900 border border-white/5 text-slate-400 hover:text-white hover:bg-slate-800'">
                            All ({{ stats.total }})
                        </button>
                        <button @click="filterByStatus('pending')" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all" :class="statusFilter == 'pending' ? 'bg-amber-600 text-white shadow-md shadow-amber-600/15' : 'bg-slate-900 border border-white/5 text-slate-400 hover:text-white hover:bg-slate-800'">
                            Pending ({{ stats.pending }})
                        </button>
                        <button @click="filterByStatus('contacted')" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all" :class="statusFilter == 'contacted' ? 'bg-blue-600 text-white shadow-md shadow-blue-600/15' : 'bg-slate-900 border border-white/5 text-slate-400 hover:text-white hover:bg-slate-800'">
                            Contacted ({{ stats.contacted }})
                        </button>
                        <button @click="filterByStatus('in_progress')" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all" :class="statusFilter == 'in_progress' ? 'bg-purple-600 text-white shadow-md shadow-purple-600/15' : 'bg-slate-900 border border-white/5 text-slate-400 hover:text-white hover:bg-slate-800'">
                            In Progress ({{ stats.in_progress }})
                        </button>
                        <button @click="filterByStatus('completed')" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all" :class="statusFilter == 'completed' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/15' : 'bg-slate-900 border border-white/5 text-slate-400 hover:text-white hover:bg-slate-800'">
                            Completed ({{ stats.completed }})
                        </button>
                    </div>
                    <div class="text-xs text-slate-500 font-semibold">
                        Showing {{ queries.length }} client records
                    </div>
                </div>

                <!-- Inquiry List -->
                <div v-if="queries.length === 0" class="glass-panel p-12 text-center rounded-2xl border border-white/5">
                    <div class="w-16 h-16 rounded-full bg-slate-900 border border-white/5 flex items-center justify-center mx-auto text-slate-500 mb-4">
                        <i class="fa-solid fa-folder-open text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-1">No Inquiries Found</h3>
                    <p class="text-slate-400 text-xs max-w-sm mx-auto">There are no client inquiries matching this filter selection.</p>
                </div>

                <div v-else class="space-y-4">
                    <div v-for="query in queries" :key="query.id" class="glass-panel rounded-2xl border border-white/5 overflow-hidden transition-all hover:border-white/10">
                        <!-- Summary Row -->
                        <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 cursor-pointer" @click="toggleDetails(query.id); initForm(query)">
                            <div class="space-y-1">
                                <div class="flex items-center space-x-3">
                                    <h3 class="font-bold text-white text-md">{{ query.name }}</h3>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold tracking-wide uppercase"
                                        :class="{
                                            'bg-indigo-500/20 text-indigo-400 border border-indigo-500/30': query.project_type === 'static',
                                            'bg-purple-500/20 text-purple-400 border border-purple-500/30': query.project_type === 'dynamic',
                                            'bg-pink-500/20 text-pink-400 border border-pink-500/30': query.project_type === 'ecommerce',
                                            'bg-slate-500/20 text-slate-400 border border-slate-500/30': query.project_type === 'other',
                                        }">
                                        {{ getProjectTypeLabel(query.project_type) }}
                                    </span>
                                    <span v-if="query.file_path" class="px-2 py-0.5 rounded text-[10px] font-bold tracking-wide uppercase bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center">
                                        <i class="fa-solid fa-file-arrow-down mr-1"></i> Doc
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-400">
                                    <span class="flex items-center"><i class="fa-regular fa-envelope mr-1.5 text-slate-500"></i>{{ query.email }}</span>
                                    <span v-if="query.phone" class="flex items-center"><i class="fa-solid fa-phone mr-1.5 text-slate-500"></i>{{ query.phone }}</span>
                                    <span class="flex items-center"><i class="fa-regular fa-clock mr-1.5 text-slate-500"></i>{{ new Date(query.created_at).toLocaleString() }}</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between md:justify-end gap-3">
                                <!-- Status Badge -->
                                <span class="px-3 py-1 rounded-xl text-xs font-semibold border"
                                    :class="{
                                        'bg-amber-500/10 text-amber-400 border-amber-500/20': query.status === 'pending',
                                        'bg-blue-500/10 text-blue-400 border-blue-500/20': query.status === 'contacted',
                                        'bg-purple-500/10 text-purple-400 border-purple-500/20': query.status === 'in_progress',
                                        'bg-emerald-500/10 text-emerald-400 border-emerald-500/20': query.status === 'completed',
                                    }">
                                    <i class="fa-solid mr-1.5"
                                        :class="{
                                            'fa-hourglass-half': query.status === 'pending',
                                            'fa-phone-volume': query.status === 'contacted',
                                            'fa-code': query.status === 'in_progress',
                                            'fa-check-double': query.status === 'completed',
                                        }"></i>
                                    {{ query.status.replace('_', ' ') }}
                                </span>

                                <div class="w-8 h-8 rounded-lg bg-slate-900 border border-white/5 flex items-center justify-center text-slate-500 hover:text-white transition-colors">
                                    <i class="fa-solid fa-chevron-down transition-transform duration-200" :class="{ 'rotate-180': expandedQueries[query.id] }"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Details Block -->
                        <div v-if="expandedQueries[query.id]" class="border-t border-white/5 bg-slate-950/20 p-6 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                
                                <!-- Message and Doc download -->
                                <div class="space-y-4">
                                    <div class="space-y-2">
                                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center">
                                            <i class="fa-regular fa-file-lines mr-2"></i> Inquiry Requirements Description
                                        </h4>
                                        <div class="p-4 rounded-xl bg-slate-900/60 border border-white/5 text-sm text-slate-300 whitespace-pre-wrap leading-relaxed">
                                            {{ query.message }}
                                        </div>
                                    </div>

                                    <!-- Download document link if exists -->
                                    <div v-if="query.file_path" class="space-y-2">
                                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center">
                                            <i class="fa-solid fa-paperclip mr-2"></i> Requirement Document Attached
                                        </h4>
                                        <a :href="query.file_path" target="_blank" class="inline-flex items-center space-x-3 px-4 py-3 rounded-xl bg-slate-900 border border-emerald-500/20 hover:border-emerald-500/40 text-emerald-400 hover:text-emerald-300 text-xs font-bold transition-all shadow-sm">
                                            <i class="fa-solid fa-file-arrow-down text-lg"></i>
                                            <span>Download Client Requirements Document</span>
                                        </a>
                                    </div>
                                </div>

                                <!-- Form modification -->
                                <div class="space-y-2" v-if="queryForms[query.id]">
                                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center">
                                        <i class="fa-solid fa-sliders mr-2"></i> Administrative Controls
                                    </h4>
                                    
                                    <div class="space-y-4 p-4 rounded-xl bg-slate-900/60 border border-white/5">
                                        <div class="grid grid-cols-2 gap-4">
                                            <!-- Status drop list -->
                                            <div>
                                                <label class="block text-[11px] font-semibold text-slate-400 mb-1">Status</label>
                                                <select v-model="queryForms[query.id].status" class="w-full p-2.5 rounded-lg bg-slate-950 border border-white/10 text-xs text-slate-300 focus:outline-none focus:border-indigo-500 cursor-pointer">
                                                    <option value="pending">Pending</option>
                                                    <option value="contacted">Contacted Client</option>
                                                    <option value="in_progress">In Development</option>
                                                    <option value="completed">Completed Work</option>
                                                </select>
                                            </div>

                                            <!-- Form buttons -->
                                            <div class="flex items-end space-x-2">
                                                <button @click="updateQuery(query.id)" class="flex-grow py-2.5 px-4 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-lg text-xs transition-colors cursor-pointer">
                                                    Save Updates
                                                </button>
                                                <button @click="deleteQuery(query.id)" class="p-2.5 bg-rose-950/20 hover:bg-rose-950/50 border border-rose-500/20 hover:border-rose-500/40 text-rose-400 hover:text-rose-300 rounded-lg text-xs transition-colors cursor-pointer" title="Delete record">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Notes field -->
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-400 mb-1">Developer Notes (Visible to 3 devs)</label>
                                            <textarea v-model="queryForms[query.id].admin_notes" rows="2" placeholder="Write logs, follow ups, budget deals..." class="w-full p-2.5 rounded-lg bg-slate-950 border border-white/10 text-xs text-slate-300 placeholder-slate-600 focus:outline-none focus:border-indigo-500 resize-y"></textarea>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
