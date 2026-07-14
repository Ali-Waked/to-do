<template>
    <AuthenticatedLayout page-title="Create Category">
        <Head title="Create Category" />
        <div class="max-w-5xl mx-auto">
            <div class="flex items-center gap-2 text-sm text-on-surface-variant mb-6">
                <Link :href="route('categories.index')" class="hover:text-primary transition-colors">Categories</Link>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-on-surface font-medium">Create</span>
            </div>
            <div class="rounded-2xl border border-outline-variant/70 bg-surface-container-lowest p-6 lg:p-8">
                <CategoryForm :colors="colors" :icons="icons" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'
import CategoryForm from './CategoryForm.vue'

defineProps({
    colors: { type: Array, default: () => [] },
    icons: { type: Array, default: () => [] },
})
</script>
