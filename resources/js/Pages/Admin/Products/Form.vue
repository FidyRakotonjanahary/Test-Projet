<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    product: Object,
    categories: Array,
});

const isEditing = computed(() => !!props.product);
const imagePreview = ref(props.product?.image ? `/storage/${props.product.image}` : null);

const form = useForm({
    _method: isEditing.value ? 'put' : 'post',
    category_id: props.product?.category_id ?? null,
    name: props.product?.name ?? '',
    sku: props.product?.sku ?? '',
    description: props.product?.description ?? '',
    price: props.product?.price ?? 0,
    quantity: props.product?.quantity ?? 0,
    alert_threshold: props.product?.alert_threshold ?? 5,
    image: null,
    is_active: props.product ? !!props.product.is_active : true,
});

const onImageChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.image = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const submit = () => {
    if (isEditing.value) {
        // Special handling for file upload with PUT in Laravel
        // We use POST + _method: 'put' in the form data
        form.post(route('admin.products.update', props.product.id), {
            forceFormData: true,
        });
    } else {
        form.post(route('admin.products.store'));
    }
};
</script>

<template>
    <Head :title="isEditing ? 'Modifier le produit' : 'Nouveau produit'" />

    <AdminLayout>
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center space-x-4 mb-6">
                <Link :href="route('admin.products.index')" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </Link>
                <h1 class="text-2xl font-bold text-gray-900">{{ isEditing ? 'Modifier' : 'Ajouter' }} un produit</h1>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Image Upload -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Image du produit</label>
                        <div class="flex items-start space-x-6">
                            <div class="w-32 h-32 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden bg-gray-50">
                                <img v-if="imagePreview" :src="imagePreview" class="w-full h-full object-cover">
                                <svg v-else class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="flex-1">
                                <input 
                                    type="file" 
                                    @change="onImageChange" 
                                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                    accept="image/*"
                                >
                                <p class="mt-2 text-xs text-gray-500">PNG, JPG ou GIF jusqu'à 2Mo.</p>
                                <div v-if="form.errors.image" class="mt-1 text-sm text-red-600">{{ form.errors.image }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Name -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Nom du produit</label>
                        <input v-model="form.name" type="text" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
                    </div>

                    <!-- SKU -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SKU</label>
                        <input v-model="form.sku" type="text" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 font-mono uppercase">
                        <div v-if="form.errors.sku" class="mt-1 text-sm text-red-600">{{ form.errors.sku }}</div>
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Catégorie</label>
                        <select v-model="form.category_id" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option :value="null">Sélectionner une catégorie</option>
                            <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                        </select>
                        <div v-if="form.errors.category_id" class="mt-1 text-sm text-red-600">{{ form.errors.category_id }}</div>
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea v-model="form.description" rows="3" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                        <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                    </div>

                    <!-- Price -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Prix (€)</label>
                        <input v-model="form.price" type="number" step="0.01" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <div v-if="form.errors.price" class="mt-1 text-sm text-red-600">{{ form.errors.price }}</div>
                    </div>

                    <!-- Quantity -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Quantité initiale</label>
                        <input 
                            v-model="form.quantity" 
                            type="number" 
                            :disabled="isEditing"
                            class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-100 disabled:text-gray-500"
                        >
                        <p v-if="isEditing" class="mt-1 text-xs text-gray-500">Utilisez la section Stock pour modifier la quantité.</p>
                        <div v-if="form.errors.quantity" class="mt-1 text-sm text-red-600">{{ form.errors.quantity }}</div>
                    </div>

                    <!-- Alert Threshold -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Seuil d'alerte</label>
                        <input v-model="form.alert_threshold" type="number" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <div v-if="form.errors.alert_threshold" class="mt-1 text-sm text-red-600">{{ form.errors.alert_threshold }}</div>
                    </div>

                    <!-- Status -->
                    <div class="flex items-center mt-6">
                        <label class="inline-flex items-center cursor-pointer">
                            <input v-model="form.is_active" type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 relative"></div>
                            <span class="ml-3 text-sm font-medium text-gray-700">Produit actif</span>
                        </label>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 border-t border-gray-100 flex items-center justify-end space-x-4">
                    <Link :href="route('admin.products.index')" class="text-sm font-medium text-gray-600 hover:text-gray-800">
                        Annuler
                    </Link>
                    <button 
                        type="submit" 
                        :disabled="form.processing"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors disabled:opacity-50"
                    >
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
