<template>
    <AuthenticatedLayout page-title="New Task">
        <Head title="New Task" />
        <TaskForm :categories="categories" :task="null" />
    </AuthenticatedLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'
import TaskForm from './TaskForm.vue'

defineProps({
    categories: { type: Array, default: () => [] },
})
</script>
