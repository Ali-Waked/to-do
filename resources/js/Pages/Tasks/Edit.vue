<template>
    <AuthenticatedLayout :page-title="`Edit: ${task.title}`">
        <Head :title="`Edit: ${task.title}`" />
        <TaskForm :categories="categories" :task="task" />
    </AuthenticatedLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'
import TaskForm from './TaskForm.vue'

defineProps({
    task: { type: Object, required: true },
    categories: { type: Array, default: () => [] },
})
</script>
