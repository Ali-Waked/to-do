<template>
    <AuthenticatedLayout :page-title="`Edit ${category.name}`">
        <Head :title="`Edit ${category.name}`" />
        <div class="max-w-5xl mx-auto">
            <div class="flex items-center gap-2 text-sm text-on-surface-variant mb-6">
                <Link :href="route('categories.index')" class="hover:text-primary transition-colors">Categories</Link>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <Link :href="route('categories.show', category.uuid)" class="hover:text-primary transition-colors">{{ category.name }}</Link>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-on-surface font-medium">Edit</span>
            </div>
            <div class="rounded-2xl border border-outline-variant/70 bg-surface-container-lowest p-6 lg:p-8">
                <CategoryForm :category="category" :colors="colors" :icons="icons" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'
import CategoryForm from './CategoryForm.vue'

defineProps({
    category: { type: Object, required: true },
    colors: { type: Array, default: () => [] },
    icons: { type: Array, default: () => [] },
})
</script>
