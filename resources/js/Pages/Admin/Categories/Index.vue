<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Pagination from '@/Components/Admin/Pagination.vue';
import { Head, Link, router } from '@inertiajs/vue3';

import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    categories: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');

const updateFilters = debounce(() => {
    router.get(route('admin.categories.index'), {
        search: search.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch(search, () => {
    updateFilters();
});

const deleteCategory = (category) => {
    if (category.products_count > 0) {
        alert(`Impossible de supprimer "${category.name}" : elle contient ${category.products_count} produit(s).`);
        return;
    }
    if (confirm(`Supprimer la catégorie "${category.name}" ?`)) {
        router.delete(route('admin.categories.destroy', category.id));
    }
};
</script>

<template>
    <Head title="Catégories" />

    <AdminLayout>
        <div class="space-y-6 text-[#1e293b]">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold">Catégories</h1>
                <Link 
                    :href="route('admin.categories.create')" 
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-all shadow-sm"
                >
                    Nouvelle catégorie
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

            <!-- Search Bar -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-[#e2e8f0]">
                <div class="relative max-w-md">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-[#94a3b8]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input 
                        v-model="search" 
                        type="text" 
                        placeholder="Rechercher une catégorie..." 
                        class="w-full border-[#e2e8f0] rounded-lg pl-10 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-[#e2e8f0] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#f8fafc] text-[#64748b] uppercase text-xs font-bold tracking-widest">
                            <tr>
                                <th class="px-6 py-4">Nom</th>
                                <th class="px-6 py-4">Slug</th>
                                <th class="px-6 py-4">Description</th>
                                <th class="px-6 py-4 text-center">Produits</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#e2e8f0]">
                            <tr v-for="category in categories.data" :key="category.id" class="hover:bg-[#f8fafc] transition-colors">
                                <td class="px-6 py-4 font-semibold text-[#0f172a]">{{ category.name }}</td>
                                <td class="px-6 py-4 font-mono text-xs text-[#64748b]">{{ category.slug }}</td>
                                <td class="px-6 py-4 text-[#64748b] max-w-xs truncate" :title="category.description">
                                    {{ category.description || '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                        {{ category.products_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-3">
                                    <Link :href="route('admin.categories.edit', category.id)" class="text-blue-600 hover:text-blue-900 font-bold">Éditer</Link>
                                    <button @click="deleteCategory(category)" class="text-red-600 hover:text-red-900 font-bold">Supprimer</button>
                                </td>
                            </tr>
                            <tr v-if="categories.data.length === 0">
                                <td colspan="5" class="px-6 py-10 text-center text-[#94a3b8] italic">Aucune catégorie trouvée.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-[#e2e8f0] bg-[#f8fafc] flex justify-center">
                    <Pagination :links="categories.links" />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
