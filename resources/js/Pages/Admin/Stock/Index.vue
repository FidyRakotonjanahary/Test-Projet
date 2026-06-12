<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Pagination from '@/Components/Admin/Pagination.vue';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    movements: Object,
    lowStockProducts: Array,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const type = ref(props.filters?.type || '');

const updateFilters = debounce(() => {
    router.get(route('admin.stock.index'), {
        search: search.value,
        type: type.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, type], () => {
    updateFilters();
});

const showModal = ref(false);
const selectedProduct = ref(null);

const form = useForm({
    type: 'in',
    quantity: 1,
    reason: '',
    unit_price: 0,
});

const openMovementModal = (product) => {
    selectedProduct.value = product;
    form.unit_price = product.price;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
};

const submit = () => {
    form.post(route('admin.stock.movement', selectedProduct.value.id), {
        onSuccess: () => closeModal(),
    });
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

const getTypeLabel = (type) => {
    switch (type) {
        case 'in': return 'Entrée';
        case 'out': return 'Sortie';
        case 'adjustment': return 'Ajustement';
        default: return type;
    }
};
</script>

<template>
    <Head title="Gestion du stock" />

    <AdminLayout>
        <div class="space-y-6">
            <h1 class="text-2xl font-bold text-gray-900">Gestion du stock</h1>

            <!-- Low Stock Alerts -->
            <div v-if="lowStockProducts.length > 0" class="bg-amber-50 border-l-4 border-amber-400 p-6 rounded-r-xl shadow-sm">
                <div class="flex items-center mb-4 text-amber-800 font-bold">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    Alertes stock faible ({{ lowStockProducts.length }})
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div v-for="product in lowStockProducts" :key="product.id" class="bg-white p-4 rounded-lg shadow-sm border border-amber-100 flex items-center justify-between">
                        <div>
                            <div class="font-bold text-gray-900">{{ product.name }}</div>
                            <div class="text-sm text-red-600 font-medium">Stock: {{ product.quantity }} <span class="text-gray-400">/ Seuil: {{ product.alert_threshold }}</span></div>
                        </div>
                        <button 
                            @click="openMovementModal(product)"
                            class="bg-amber-600 text-white px-3 py-1.5 rounded-md text-sm font-medium hover:bg-amber-700 transition-colors"
                        >
                            Opération
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-wrap gap-4 items-center">
                <div class="flex-1 min-w-[200px]">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input 
                            v-model="search" 
                            type="text" 
                            placeholder="Rechercher un produit..." 
                            class="w-full border-gray-300 rounded-lg pl-10 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>
                </div>
                <div class="w-48">
                    <select v-model="type" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tous les types</option>
                        <option value="in">Entrée</option>
                        <option value="out">Sortie</option>
                        <option value="adjustment">Ajustement</option>
                    </select>
                </div>
            </div>

            <!-- Movements Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="font-bold text-gray-900">Historique des mouvements</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-500">
                        <thead class="bg-gray-50 text-gray-700 uppercase text-xs font-bold tracking-wider">
                            <tr>
                                <th class="px-6 py-3">Date</th>
                                <th class="px-6 py-3">Produit</th>
                                <th class="px-6 py-3">Type</th>
                                <th class="px-6 py-3 text-center">Quantité</th>
                                <th class="px-6 py-3">Raison</th>
                                <th class="px-6 py-3 text-right">P.U.</th>
                                <th class="px-6 py-3">Par</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            <tr v-for="movement in movements.data" :key="movement.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-xs whitespace-nowrap">{{ formatDate(movement.created_at) }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-900">{{ movement.product.name }}</td>
                                <td class="px-6 py-4">
                                    <span :class="['px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-widest', getMovementBadgeClass(movement.type)]">
                                        {{ getTypeLabel(movement.type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center font-bold">{{ movement.quantity }}</td>
                                <td class="px-6 py-4 max-w-xs truncate italic" :title="movement.reason">{{ movement.reason || '-' }}</td>
                                <td class="px-6 py-4 text-right font-mono">{{ movement.unit_price ? movement.unit_price + '€' : '-' }}</td>
                                <td class="px-6 py-4">{{ movement.user.name }}</td>
                            </tr>
                            <tr v-if="movements.data.length === 0">
                                <td colspan="7" class="px-6 py-10 text-center text-gray-500 italic">Aucun mouvement enregistré.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-center">
                    <Pagination :links="movements.links" />
                </div>
            </div>
        </div>

        <!-- Add Movement Modal -->
        <Modal :show="showModal" @close="closeModal">
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                    Nouvelle opération : {{ selectedProduct?.name }}
                </h2>

                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <InputLabel for="type" value="Type de mouvement" />
                        <select id="type" v-model="form.type" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="in">Entrée de stock (+)</option>
                            <option value="out">Sortie de stock (-)</option>
                            <option value="adjustment">Ajustement global (Set)</option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.type" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="quantity" value="Quantité" />
                            <TextInput
                                id="quantity"
                                type="number"
                                class="mt-1 block w-full"
                                v-model="form.quantity"
                                required
                                min="0"
                            />
                            <InputError class="mt-2" :message="form.errors.quantity" />
                        </div>
                        <div>
                            <InputLabel for="unit_price" value="Prix unitaire (€)" />
                            <TextInput
                                id="unit_price"
                                type="number"
                                step="0.01"
                                class="mt-1 block w-full font-mono text-right"
                                v-model="form.unit_price"
                            />
                            <InputError class="mt-2" :message="form.errors.unit_price" />
                        </div>
                    </div>

                    <div>
                        <InputLabel for="reason" value="Raison / Commentaire" />
                        <textarea
                            id="reason"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                            rows="3"
                            v-model="form.reason"
                            placeholder="Optionnel..."
                        ></textarea>
                        <InputError class="mt-2" :message="form.errors.reason" />
                    </div>

                    <div class="mt-8 flex justify-end space-x-3 pt-4 border-t border-gray-100">
                        <SecondaryButton @click="closeModal" type="button">Annuler</SecondaryButton>
                        <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            Valider l'opération
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>
    </AdminLayout>
</template>
