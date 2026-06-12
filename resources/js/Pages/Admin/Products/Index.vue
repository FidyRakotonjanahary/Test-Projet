<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Pagination from '@/Components/Admin/Pagination.vue';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    products: Object,
    categories: Array,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const category_id = ref(props.filters?.category_id || null);
const stock = ref(props.filters?.stock || null);
const status = ref(props.filters?.status || null);

const updateFilters = debounce(() => {
    router.get(route('admin.products.index'), {
        search: search.value,
        category_id: category_id.value,
        stock: stock.value,
        status: status.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, category_id, stock, status], () => {
    updateFilters();
});

const deleteProduct = (product) => {
    if (confirm(`Supprimer "${product.name}" ?\nCette action supprimera aussi tous ses mouvements de stock.`)) {
        router.delete(route('admin.products.destroy', product.id));
    }
};

const showAdjustmentModal = ref(false);
const selectedProduct = ref(null);

const adjustmentForm = useForm({
    type: 'in',
    quantity: 1,
    reason: 'Réapprovisionnement rapide',
    unit_price: 0,
});

const openAdjustmentModal = (product) => {
    selectedProduct.value = product;
    adjustmentForm.unit_price = product.price;
    showAdjustmentModal.value = true;
};

const closeAdjustmentModal = () => {
    showAdjustmentModal.value = false;
    adjustmentForm.reset();
};

const submitAdjustment = () => {
    adjustmentForm.post(route('admin.stock.movement', selectedProduct.value.id), {
        onSuccess: () => {
            closeAdjustmentModal();
            router.reload({ only: ['products'] });
        },
    });
};

const formatCurrency = (value) => {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
    }).format(value);
};
</script>

<template>
    <Head title="Produits" />

    <AdminLayout>
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Produits</h1>
                <Link 
                    :href="route('admin.products.create')" 
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors"
                >
                    Nouveau produit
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
                <div class="flex-1 min-w-[200px]">
                    <input 
                        v-model="search" 
                        type="text" 
                        placeholder="Rechercher par nom ou SKU..." 
                        class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>
                <div class="w-48">
                    <select v-model="category_id" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option :value="null">Toutes les catégories</option>
                        <option v-for="category in categories" :key="category.id" :value="category.id">
                            {{ category.name }}
                        </option>
                    </select>
                </div>
                <div class="w-48">
                    <select v-model="stock" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option :value="null">Tout le stock</option>
                        <option value="low">Stock faible</option>
                    </select>
                </div>
                <div class="w-48">
                    <select v-model="status" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option :value="null">Tous les statuts</option>
                        <option value="active">Actif</option>
                        <option value="inactive">Inactif</option>
                    </select>
                </div>
            </div>

            <!-- Products Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase font-medium">
                            <tr>
                                <th class="px-6 py-3">Image</th>
                                <th class="px-6 py-3">Produit</th>
                                <th class="px-6 py-3">Catégorie</th>
                                <th class="px-6 py-3">Prix</th>
                                <th class="px-6 py-3 text-center">Quantité</th>
                                <th class="px-6 py-3 text-center">Statut</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="product in products.data" :key="product.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <img v-if="product.image" :src="'/storage/' + product.image" class="w-10 h-10 rounded shadow-sm object-cover" alt="">
                                    <div v-else class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center text-gray-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ product.name }}</div>
                                    <div class="text-xs text-gray-500 font-mono">{{ product.sku }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ product.category?.name }}
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ formatCurrency(product.price) }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex flex-col items-center">
                                        <span :class="['font-bold', product.quantity <= product.alert_threshold ? 'text-red-600' : 'text-gray-900']">
                                            {{ product.quantity }}
                                        </span>
                                        <span v-if="product.quantity <= product.alert_threshold" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800 mt-1">
                                            ⚠ Faible
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span 
                                        :class="[
                                            'px-2 py-1 rounded-full text-xs font-bold uppercase tracking-wider',
                                            product.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'
                                        ]"
                                    >
                                        {{ product.is_active ? 'Actif' : 'Inactif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-3">
                                    <button 
                                        v-if="product.quantity <= product.alert_threshold"
                                        @click="openAdjustmentModal(product)"
                                        class="text-amber-600 hover:text-amber-900 font-bold"
                                        title="Ajustement rapide du stock"
                                    >
                                        Ajuster
                                    </button>
                                    <Link :href="route('admin.products.edit', product.id)" class="text-blue-600 hover:text-blue-900 font-medium">Éditer</Link>
                                    <button @click="deleteProduct(product)" class="text-red-600 hover:text-red-900 font-medium">Supprimer</button>
                                </td>
                            </tr>
                            <tr v-if="products.data.length === 0">
                                <td colspan="7" class="px-6 py-10 text-center text-gray-500 italic">Aucun produit trouvé.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-center">
                    <Pagination :links="products.links" />
                </div>
            </div>
        </div>

        <!-- Adjustment Modal -->
        <Modal :show="showAdjustmentModal" @close="closeAdjustmentModal">
            <div class="p-8">
                <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                    <div class="p-2 bg-amber-100 rounded-lg mr-3">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    Réapprovisionnement : {{ selectedProduct?.name }}
                </h2>

                <form @submit.prevent="submitAdjustment" class="space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <InputLabel for="adj_quantity" value="Quantité à ajouter" class="text-xs font-black uppercase tracking-widest text-slate-400 mb-2" />
                            <TextInput
                                id="adj_quantity"
                                type="number"
                                class="w-full"
                                v-model="adjustmentForm.quantity"
                                required
                                min="1"
                            />
                            <InputError class="mt-2" :message="adjustmentForm.errors.quantity" />
                        </div>
                        <div>
                            <InputLabel for="adj_price" value="Prix unitaire (€)" class="text-xs font-black uppercase tracking-widest text-slate-400 mb-2" />
                            <TextInput
                                id="adj_price"
                                type="number"
                                step="0.01"
                                class="w-full font-mono"
                                v-model="adjustmentForm.unit_price"
                                required
                            />
                            <InputError class="mt-2" :message="adjustmentForm.errors.unit_price" />
                        </div>
                    </div>

                    <div>
                        <InputLabel for="adj_reason" value="Commentaire" class="text-xs font-black uppercase tracking-widest text-slate-400 mb-2" />
                        <textarea
                            id="adj_reason"
                            class="w-full border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 text-sm font-medium"
                            rows="3"
                            v-model="adjustmentForm.reason"
                        ></textarea>
                    </div>

                    <div class="flex justify-end space-x-4 pt-6 border-t border-slate-100">
                        <SecondaryButton @click="closeAdjustmentModal" type="button" class="rounded-xl px-6">Annuler</SecondaryButton>
                        <button
                            type="submit"
                            :disabled="adjustmentForm.processing"
                            class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-500/20 disabled:opacity-50"
                        >
                            Valider l'ajustement
                        </button>
                    </div>
                </form>
            </div>
        </Modal>
    </AdminLayout>
</template>
