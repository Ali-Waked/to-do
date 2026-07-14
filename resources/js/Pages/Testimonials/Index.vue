<template>
    <AuthenticatedLayout page-title="Testimonials">
        <Head title="Testimonials" />
        <template #actions>
            <Link :href="route('testimonials.create')" class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all flex-shrink-0 cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">add</span>
                New Testimonial
            </Link>
        </template>
        <div class="max-w-container-max mx-auto space-y-8">
            <div>
                <h2 class="text-2xl font-bold text-on-surface">Testimonials</h2>
                <p class="text-sm text-on-surface-variant mt-1">Manage customer testimonials shown on your landing page.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-surface-container-lowest border border-outline-variant/70 rounded-2xl p-5">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center mb-4" style="background-color: color-mix(in srgb, var(--color-primary) 18%, transparent)">
                        <span class="material-symbols-outlined" style="color: var(--color-primary)">format_quote</span>
                    </div>
                    <p class="text-3xl font-bold text-on-surface">{{ stats.total }}</p>
                    <p class="text-sm text-on-surface-variant/80 mt-1">Total Testimonials</p>
                </div>
                <div class="bg-surface-container-lowest border border-outline-variant/70 rounded-2xl p-5">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center mb-4" style="background-color: color-mix(in srgb, var(--color-success) 18%, transparent)">
                        <span class="material-symbols-outlined" style="color: var(--color-success)">star</span>
                    </div>
                    <p class="text-3xl font-bold text-on-surface">{{ stats.featured }}</p>
                    <p class="text-sm text-on-surface-variant/80 mt-1">Featured</p>
                </div>
                <div class="bg-surface-container-lowest border border-outline-variant/70 rounded-2xl p-5">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center mb-4" style="background-color: color-mix(in srgb, var(--color-warning) 18%, transparent)">
                        <span class="material-symbols-outlined" style="color: var(--color-warning)">thumb_up</span>
                    </div>
                    <p class="text-3xl font-bold text-on-surface">{{ stats.avgRating }}</p>
                    <p class="text-sm text-on-surface-variant/80 mt-1">Avg Rating</p>
                </div>
            </div>

            <div v-if="testimonials.length === 0">
                <EmptyState icon="format_quote" title="No testimonials yet" description="Add testimonials from your customers to build trust on your landing page.">
                    <Link :href="route('testimonials.create')" class="mt-5 inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Add Testimonial
                    </Link>
                </EmptyState>
            </div>

            <div v-else class="space-y-3">
                <div v-for="testimonial in testimonials" :key="testimonial.id" class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/30 transition-all hover:border-outline-variant">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-grow min-w-0">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="flex gap-0.5">
                                    <span v-for="i in testimonial.rating" :key="i" class="material-symbols-outlined text-primary text-sm">star</span>
                                </div>
                                <span v-if="testimonial.is_featured" class="px-2 py-0.5 text-xs font-medium rounded-full bg-primary/10 text-primary">Featured</span>
                            </div>
                            <p class="text-sm text-on-surface mb-3 line-clamp-2">"{{ testimonial.content }}"</p>
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-primary/20 flex items-center justify-center text-xs font-semibold text-primary">
                                    {{ testimonial.author_name?.charAt(0) }}
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-on-surface">{{ testimonial.author_name }}</span>
                                    <span v-if="testimonial.author_role || testimonial.author_company" class="text-xs text-on-surface-variant">
                                        {{ testimonial.author_role }}{{ testimonial.author_role && testimonial.author_company ? ', ' : '' }}{{ testimonial.author_company }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-1 flex-shrink-0">
                            <Link :href="route('testimonials.edit', testimonial.uuid)" class="p-2 hover:bg-surface-container-low rounded-lg transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[18px] text-on-surface-variant">edit</span>
                            </Link>
                            <button @click="deleteTestimonial(testimonial)" class="p-2 hover:bg-surface-container-low rounded-lg transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[18px] text-error">delete</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <ConfirmDeleteModal
            :show="showDeleteModal"
            title="Delete Testimonial"
            :item-name="testimonialToDelete?.author_name || ''"
            description="This testimonial will be permanently removed."
            :loading="deleting"
            @close="closeDeleteModal"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'
import EmptyState from '@/Components/EmptyState.vue'
import ConfirmDeleteModal from '@/Components/ConfirmDeleteModal.vue'

const props = defineProps({
    testimonials: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({ total: 0, featured: 0, avgRating: 0 }) },
})

const showDeleteModal = ref(false)
const testimonialToDelete = ref(null)
const deleting = ref(false)

function deleteTestimonial(testimonial) {
    testimonialToDelete.value = testimonial
    showDeleteModal.value = true
}

function closeDeleteModal() {
    showDeleteModal.value = false
    testimonialToDelete.value = null
    deleting.value = false
}

function confirmDelete() {
    deleting.value = true
    router.delete(route('testimonials.destroy', testimonialToDelete.value.uuid), {
        onFinish: () => closeDeleteModal(),
    })
}
</script>
