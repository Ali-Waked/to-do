<template>
    <AuthenticatedLayout :page-title="pageTitle">
        <Head :title="pageTitle" />
        <div class="max-w-2xl mx-auto space-y-8">
            <div>
                <h2 class="text-2xl font-bold text-on-surface">{{ pageTitle }}</h2>
                <p class="text-sm text-on-surface-variant mt-1">{{ form.id ? 'Update the testimonial details.' : 'Share what a customer said about your product.' }}</p>
            </div>

            <form @submit.prevent="submit" class="bg-surface-container-lowest border border-outline-variant/70 rounded-2xl p-6 space-y-6">
                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1.5">Author Name *</label>
                    <input v-model="form.author_name" type="text" class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant/70 rounded-xl text-sm text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all" placeholder="e.g. Sarah Kim" />
                    <p v-if="form.errors.author_name" class="text-xs text-error mt-1">{{ form.errors.author_name }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1.5">Role</label>
                        <input v-model="form.author_role" type="text" class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant/70 rounded-xl text-sm text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all" placeholder="e.g. CTO" />
                        <p v-if="form.errors.author_role" class="text-xs text-error mt-1">{{ form.errors.author_role }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-on-surface mb-1.5">Company</label>
                        <input v-model="form.author_company" type="text" class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant/70 rounded-xl text-sm text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all" placeholder="e.g. Buildcraft" />
                        <p v-if="form.errors.author_company" class="text-xs text-error mt-1">{{ form.errors.author_company }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1.5">Testimonial *</label>
                    <textarea v-model="form.content" rows="4" class="w-full px-4 py-2.5 bg-surface-container-low border border-outline-variant/70 rounded-xl text-sm text-on-surface placeholder:text-on-surface-variant/50 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all resize-none" placeholder="What did they say about your product?"></textarea>
                    <p v-if="form.errors.content" class="text-xs text-error mt-1">{{ form.errors.content }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-on-surface mb-1.5">Rating *</label>
                    <div class="flex items-center gap-1">
                        <button v-for="i in 5" :key="i" type="button" @click="form.rating = i" class="cursor-pointer">
                            <span class="material-symbols-outlined text-2xl transition-colors" :class="i <= form.rating ? 'text-primary' : 'text-on-surface-variant/30'">star</span>
                        </button>
                    </div>
                    <p v-if="form.errors.rating" class="text-xs text-error mt-1">{{ form.errors.rating }}</p>
                </div>

                <div class="flex items-center gap-3">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input v-model="form.is_featured" type="checkbox" class="sr-only peer" />
                        <div class="w-11 h-6 bg-surface-container-high peer-focus:ring-2 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                    </label>
                    <span class="text-sm text-on-surface">Featured on landing page</span>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <Link :href="route('testimonials.index')" class="px-5 py-2.5 text-sm font-medium rounded-xl border border-outline-variant text-on-surface hover:bg-surface-container-high transition-colors cursor-pointer">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing" class="px-5 py-2.5 text-sm font-medium rounded-xl bg-primary text-on-primary hover:brightness-110 transition-all disabled:opacity-50 flex items-center gap-2 cursor-pointer">
                        <svg v-if="form.processing" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                        </svg>
                        {{ form.id ? 'Update Testimonial' : 'Create Testimonial' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/Authenticated.vue'

const props = defineProps({
    pageTitle: { type: String, default: 'New Testimonial' },
    testimonial: { type: Object, default: null },
})

const form = useForm({
    id: props.testimonial?.id || null,
    author_name: props.testimonial?.author_name || '',
    author_role: props.testimonial?.author_role || '',
    author_company: props.testimonial?.author_company || '',
    content: props.testimonial?.content || '',
    rating: props.testimonial?.rating || 5,
    is_featured: props.testimonial?.is_featured || false,
})

function submit() {
    if (form.id) {
        form.put(route('testimonials.update', form.id))
    } else {
        form.post(route('testimonials.store'))
    }
}
</script>
