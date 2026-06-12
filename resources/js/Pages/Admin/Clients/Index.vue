<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Pagination from '@/Components/Admin/Pagination.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    clients: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const status = ref(props.filters?.status || null);

const updateFilters = debounce(() => {
    router.get(route('admin.clients.index'), {
        search: search.value,
        status: status.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, status], () => {
    updateFilters();
});

const deleteClient = (client) => {
    if (confirm(`Supprimer le client "${client.name}" ?\nCette action est irréversible.`)) {
        router.delete(route('admin.clients.destroy', client.id));
    }
};
</script>

<template>
    <Head title="Clients" />

    <AdminLayout>
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Clients</h1>
                <Link 
                    :href="route('admin.clients.create')" 
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors"
                >
                    Nouveau client
                </Link>
            </div>

            <!-- Delete Error -->
            <div v-if="$page.props.errors.delete" 
                 class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg flex items-center gap-2">
                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                {{ $page.props.errors.delete }}
            </div>

            <!-- Filters -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-wrap gap-4 items-center">
                <div class="flex-1 min-w-[250px]">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input 
                            v-model="search" 
                            type="text" 
                            placeholder="Rechercher par nom, email ou téléphone..." 
                            class="w-full border-gray-300 rounded-lg pl-10 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>
                </div>
                <div class="w-48">
                    <select v-model="status" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option :value="null">Tous les statuts</option>
                        <option value="active">Actif</option>
                        <option value="inactive">Inactif</option>
                    </select>
                </div>
            </div>

            <!-- Clients Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase font-medium tracking-wider">
                            <tr>
                                <th class="px-6 py-3">Client</th>
                                <th class="px-6 py-3">Téléphone</th>
                                <th class="px-6 py-3">Ville</th>
                                <th class="px-6 py-3 text-center">Statut</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="client in clients.data" :key="client.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ client.name }}</div>
                                    <div class="text-xs text-gray-500">{{ client.email || '-' }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ client.phone || '-' }}
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ client.city || '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span 
                                        :class="[
                                            'px-2 py-1 rounded-full text-[10px] font-black uppercase tracking-widest',
                                            client.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'
                                        ]"
                                    >
                                        {{ client.is_active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-3">
                                    <Link :href="route('admin.clients.edit', client.id)" class="text-blue-600 hover:text-blue-900 font-medium">Éditer</Link>
                                    <button @click="deleteClient(client)" class="text-red-600 hover:text-red-900 font-medium">Supprimer</button>
                                </td>
                            </tr>
                            <tr v-if="clients.data.length === 0">
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500 italic">Aucun client trouvé.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-center">
                    <Pagination :links="clients.links" />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
