<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    stats: Object,
    lowStockProducts: Array,
    recentMovements: Array,
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
    }).format(value);
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const getMovementBadgeClass = (type) => {
    switch (type) {
        case 'in': return 'bg-green-100 text-green-800';
        case 'out': return 'bg-red-100 text-red-800';
        case 'adjustment': return 'bg-blue-100 text-blue-800';
        default: return 'bg-gray-100 text-gray-800';
    }
};
</script>

<template>
    <Head title="Tableau de bord" />

    <AdminLayout>
        <template #default>
            <div class="space-y-6">
                <!-- Page Heading -->
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Tableau de bord</h1>
                    <p class="text-gray-600">Aperçu général de votre inventaire et de votre activité.</p>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <p class="text-sm font-medium text-gray-500 uppercase">Total Produits</p>
                        <p class="mt-2 text-3xl font-bold text-gray-900">{{ stats.total_products }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <p class="text-sm font-medium text-gray-500 uppercase">Produits Actifs</p>
                        <p class="mt-2 text-3xl font-bold text-green-600">{{ stats.active_products }}</p>
                    </div>

                    <div 
                        class="p-6 rounded-xl shadow-sm border"
                        :class="stats.low_stock_count > 0 ? 'bg-red-50 border-red-100' : 'bg-white border-gray-100'"
                    >
                        <p class="text-sm font-medium uppercase" :class="stats.low_stock_count > 0 ? 'text-red-600' : 'text-gray-500'">Stock Faible</p>
                        <p class="mt-2 text-3xl font-bold" :class="stats.low_stock_count > 0 ? 'text-red-700' : 'text-gray-900'">{{ stats.low_stock_count }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <p class="text-sm font-medium text-gray-500 uppercase">Total Clients</p>
                        <p class="mt-2 text-3xl font-bold text-gray-900">{{ stats.total_clients }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <p class="text-sm font-medium text-gray-500 uppercase">Clients Actifs</p>
                        <p class="mt-2 text-3xl font-bold text-blue-600">{{ stats.active_clients }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <p class="text-sm font-medium text-gray-500 uppercase">Valeur du Stock</p>
                        <p class="mt-2 text-xl font-bold text-gray-900">{{ formatCurrency(stats.stock_value) }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Low Stock Table -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                            <h2 class="font-bold text-gray-900">Produits en stock faible</h2>
                            <Link :href="route('admin.products.index')" class="text-sm text-blue-600 hover:underline">Voir tous les produits</Link>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-600 uppercase font-medium">
                                    <tr>
                                        <th class="px-6 py-3">Nom</th>
                                        <th class="px-6 py-3 text-center">Quantité</th>
                                        <th class="px-6 py-3 text-center">Seuil</th>
                                        <th class="px-6 py-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="product in lowStockProducts" :key="product.id" class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-gray-900">{{ product.name }}</div>
                                            <div class="text-xs text-gray-500">{{ product.sku }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="text-red-600 font-bold">{{ product.quantity }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center text-gray-500">
                                            {{ product.alert_threshold }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <Link :href="route('admin.products.index', { stock: 'low' })" class="text-blue-600 hover:text-blue-800">Gérer</Link>
                                        </td>
                                    </tr>
                                    <tr v-if="lowStockProducts.length === 0">
                                        <td colspan="4" class="px-6 py-8 text-center text-gray-500 italic">Aucun produit en stock faible.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Recent Movements Table -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h2 class="font-bold text-gray-900">Derniers mouvements</h2>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-600 uppercase font-medium">
                                    <tr>
                                        <th class="px-6 py-3">Produit</th>
                                        <th class="px-6 py-3">Type</th>
                                        <th class="px-6 py-3 text-center">Qté</th>
                                        <th class="px-6 py-3">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="movement in recentMovements" :key="movement.id" class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-gray-900">{{ movement.product.name }}</div>
                                            <div class="text-xs text-gray-500">Par {{ movement.user.name }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-xs font-bold uppercase tracking-wider">
                                            <span :class="['px-2 py-1 rounded-full', getMovementBadgeClass(movement.type)]">
                                                {{ movement.type }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center font-medium">{{ movement.quantity }}</td>
                                        <td class="px-6 py-4 text-xs text-gray-500">
                                            {{ formatDate(movement.created_at) }}
                                        </td>
                                    </tr>
                                    <tr v-if="recentMovements.length === 0">
                                        <td colspan="4" class="px-6 py-8 text-center text-gray-500 italic">Aucun mouvement récent.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </AdminLayout>
</template>
