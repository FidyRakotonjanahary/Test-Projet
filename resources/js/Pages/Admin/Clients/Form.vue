<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    client: Object,
});

const isEditing = computed(() => !!props.client);

const form = useForm({
    name: props.client?.name ?? '',
    email: props.client?.email ?? '',
    phone: props.client?.phone ?? '',
    address: props.client?.address ?? '',
    city: props.client?.city ?? '',
    is_active: props.client ? !!props.client.is_active : true,
    notes: props.client?.notes ?? '',
});

const submit = () => {
    if (isEditing.value) {
        form.put(route('admin.clients.update', props.client.id));
    } else {
        form.post(route('admin.clients.store'));
    }
};
</script>

<template>
    <Head :title="isEditing ? 'Modifier le client' : 'Nouveau client'" />

    <AdminLayout>
        <div class="max-w-3xl mx-auto">
            <div class="flex items-center space-x-4 mb-6">
                <Link :href="route('admin.clients.index')" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </Link>
                <h1 class="text-2xl font-bold text-gray-900">{{ isEditing ? 'Modifier' : 'Ajouter' }} un client</h1>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div class="md:col-span-2">
                        <InputLabel for="name" value="Nom complet" />
                        <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full" required />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <!-- Email -->
                    <div>
                        <InputLabel for="email" value="Email" />
                        <TextInput id="email" v-model="form.email" type="email" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <!-- Phone -->
                    <div>
                        <InputLabel for="phone" value="Téléphone" />
                        <TextInput id="phone" v-model="form.phone" type="text" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="form.errors.phone" />
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-2">
                        <InputLabel for="address" value="Adresse" />
                        <TextInput id="address" v-model="form.address" type="text" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="form.errors.address" />
                    </div>

                    <!-- City -->
                    <div>
                        <InputLabel for="city" value="Ville" />
                        <TextInput id="city" v-model="form.city" type="text" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="form.errors.city" />
                    </div>

                    <!-- Status Toggle -->
                    <div class="flex items-center mt-6">
                        <label class="inline-flex items-center cursor-pointer">
                            <input v-model="form.is_active" type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 relative"></div>
                            <span class="ml-3 text-sm font-medium text-gray-700">Client actif</span>
                        </label>
                    </div>

                    <!-- Notes -->
                    <div class="md:col-span-2">
                        <InputLabel for="notes" value="Notes / Commentaires" />
                        <textarea id="notes" v-model="form.notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"></textarea>
                        <InputError class="mt-2" :message="form.errors.notes" />
                    </div>
                </div>

                <div class="p-6 bg-gray-50 border-t border-gray-100 flex items-center justify-end space-x-4">
                    <Link :href="route('admin.clients.index')" class="text-sm font-medium text-gray-600 hover:text-gray-800">
                        Annuler
                    </Link>
                    <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
