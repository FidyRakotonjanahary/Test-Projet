<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const props = defineProps({
    category: Object,
});

const isEditing = computed(() => !!props.category);

const form = useForm({
    name: props.category?.name ?? '',
    slug: props.category?.slug ?? '',
    description: props.category?.description ?? '',
});

// Auto-generate slug from name
watch(() => form.name, (newName) => {
    if (!isEditing.value) {
        form.slug = newName
            .toLowerCase()
            .trim()
            .normalize('NFD') // Remove accents
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9 -]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    }
});

const submit = () => {
    if (isEditing.value) {
        form.put(route('admin.categories.update', props.category.id));
    } else {
        form.post(route('admin.categories.store'));
    }
};
</script>

<template>
    <Head :title="isEditing ? 'Modifier la catégorie' : 'Nouvelle catégorie'" />

    <AdminLayout>
        <div class="max-w-2xl mx-auto text-[#1e293b]">
            <div class="flex items-center space-x-4 mb-6">
                <Link :href="route('admin.categories.index')" class="text-[#64748b] hover:text-[#0f172a]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </Link>
                <h1 class="text-2xl font-bold">{{ isEditing ? 'Modifier' : 'Ajouter' }} une catégorie</h1>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl shadow-sm border border-[#e2e8f0] overflow-hidden">
                <div class="p-6 space-y-6">
                    <!-- Name -->
                    <div>
                        <InputLabel for="name" value="Nom de la catégorie" />
                        <TextInput 
                            id="name" 
                            v-model="form.name" 
                            type="text" 
                            class="mt-1 block w-full border-[#e2e8f0] focus:border-blue-500 focus:ring-blue-500" 
                            required 
                            placeholder="ex: Électronique"
                        />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <!-- Slug -->
                    <div>
                        <InputLabel for="slug" value="Slug (URL)" />
                        <TextInput 
                            id="slug" 
                            v-model="form.slug" 
                            type="text" 
                            class="mt-1 block w-full bg-[#f8fafc] font-mono text-sm border-[#e2e8f0]" 
                            required 
                        />
                        <p class="mt-1 text-xs text-[#94a3b8]">Généré automatiquement à partir du nom.</p>
                        <InputError class="mt-2" :message="form.errors.slug" />
                    </div>

                    <!-- Description -->
                    <div>
                        <InputLabel for="description" value="Description" />
                        <textarea 
                            id="description" 
                            v-model="form.description" 
                            rows="4" 
                            class="mt-1 block w-full border-[#e2e8f0] rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                            placeholder="Description optionnelle..."
                        ></textarea>
                        <InputError class="mt-2" :message="form.errors.description" />
                    </div>
                </div>

                <div class="p-6 bg-[#f8fafc] border-t border-[#e2e8f0] flex items-center justify-end space-x-4">
                    <Link :href="route('admin.categories.index')" class="text-sm font-bold text-[#64748b] hover:text-[#0f172a]">
                        Annuler
                    </Link>
                    <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        {{ form.processing ? 'Enregistrement...' : 'Enregistrer la catégorie' }}
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
