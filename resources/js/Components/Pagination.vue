<template>
    <div v-if="data.last_page > 1" class="flex items-center justify-between pt-4">
        <p class="text-sm text-on-surface-variant/60">
            Showing {{ data.from }} to {{ data.to }} of {{ data.total }} results
        </p>
        <div class="flex items-center gap-1">
            <!-- Previous -->
            <button
                @click="goToPage(data.current_page - 1)"
                :disabled="data.current_page === 1"
                class="p-2 rounded-lg text-on-surface-variant/60 hover:bg-surface-container hover:text-on-surface transition-all duration-200 disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer"
            >
                <span class="material-symbols-outlined text-[18px]">chevron_left</span>
            </button>

            <!-- Page Numbers -->
            <template v-for="page in visiblePages" :key="page">
                <span v-if="page === '...'" class="px-2 text-on-surface-variant/40 text-sm">...</span>
                <button
                    v-else
                    @click="goToPage(page)"
                    class="min-w-[36px] h-9 rounded-lg text-sm font-medium transition-all duration-200 cursor-pointer"
                    :class="page === data.current_page
                        ? 'bg-primary text-on-primary shadow-premium-sm'
                        : 'text-on-surface-variant/60 hover:bg-surface-container hover:text-on-surface'"
                >
                    {{ page }}
                </button>
            </template>

            <!-- Next -->
            <button
                @click="goToPage(data.current_page + 1)"
                :disabled="data.current_page === data.last_page"
                class="p-2 rounded-lg text-on-surface-variant/60 hover:bg-surface-container hover:text-on-surface transition-all duration-200 disabled:opacity-30 disabled:cursor-not-allowed cursor-pointer"
            >
                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
    data: { type: Object, required: true },
    preserveScroll: { type: Boolean, default: true },
})

const visiblePages = computed(() => {
    const current = props.data.current_page
    const last = props.data.last_page
    const pages = []

    if (last <= 7) {
        for (let i = 1; i <= last; i++) pages.push(i)
        return pages
    }

    pages.push(1)

    if (current > 3) pages.push('...')

    const start = Math.max(2, current - 1)
    const end = Math.min(last - 1, current + 1)

    for (let i = start; i <= end; i++) pages.push(i)

    if (current < last - 2) pages.push('...')

    pages.push(last)

    return pages
})

function goToPage(page) {
    if (page < 1 || page > props.data.last_page || page === props.data.current_page) return

    const url = new URL(window.location.href)
    url.searchParams.set('page', page)

    router.get(url.pathname + url.search, {}, {
        preserveScroll: props.preserveScroll,
        preserveState: true,
    })
}
</script>
