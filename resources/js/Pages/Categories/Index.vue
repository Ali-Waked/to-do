<template>
    <AuthenticatedLayout page-title="Categories">
        <Head title="Categories" />
        <template #search>
            <div class="hidden sm:flex items-center bg-surface-container-high px-3 py-2 rounded-xl border border-outline-variant/30 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 transition-all">
                <span class="material-symbols-outlined text-on-surface-variant/60 text-[20px] mr-2">search</span>
                <input
                    v-model="search"
                    @input="debouncedSearch"
                    class="bg-transparent border-none focus:ring-0 text-sm placeholder:text-on-surface-variant/50 w-48 lg:w-64 outline-none text-on-surface"
                    placeholder="Search categories..."
                    type="text"
                />
            </div>
        </template>
        <template #actions>
            <Link
                :href="route('categories.create')"
                class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 active:brightness-90 transition-all flex-shrink-0 cursor-pointer"
            >
                <span class="material-symbols-outlined text-[18px]">add</span>
                New Category
            </Link>
        </template>

        <div class="max-w-7xl mx-auto space-y-8">
            <!-- Page Header -->
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-on-surface">Categories</h2>
                <p class="text-sm text-on-surface-variant/70 mt-1">Organize your tasks by context and track overall progress.</p>
            </div>

            <!-- Stats -->
            <CategoryStats v-if="stats" :stats="stats" />

            <!-- Empty State -->
            <div v-if="categories.data.length === 0 && !currentSearch" class="mt-6">
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="w-20 h-20 rounded-2xl bg-surface-container flex items-center justify-center mb-5">
                        <span class="material-symbols-outlined text-4xl text-on-surface-variant/40">folder_off</span>
                    </div>
                    <h3 class="text-lg font-semibold text-on-surface mb-1">No categories yet</h3>
                    <p class="text-sm text-on-surface-variant/70 mb-6">Create your first category to start organizing your tasks by context.</p>
                    <Link
                        :href="route('categories.create')"
                        class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-xl font-semibold text-sm shadow-sm hover:brightness-110 transition-all cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        Create Category
                    </Link>
                </div>
            </div>

            <!-- Search Empty -->
            <div v-else-if="categories.data.length === 0 && currentSearch" class="flex flex-col items-center justify-center py-16 text-center">
                <div class="w-16 h-16 rounded-2xl bg-surface-container flex items-center justify-center mb-5">
                    <span class="material-symbols-outlined text-3xl text-on-surface-variant/50">search_off</span>
                </div>
                <h3 class="text-lg font-semibold text-on-surface mb-1">No results found</h3>
                <p class="text-sm text-on-surface-variant/70">No categories match "{{ currentSearch }}". Try a different search term.</p>
            </div>

            <!-- Category Grid -->
            <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <CategoryCard
                    v-for="category in categories.data"
                    :key="category.uuid"
                    :category="category"
                    @delete="openDeleteModal"
                />
            </div>

            <!-- Pagination -->
            <Pagination :data="categories" />
        </div>

        <ConfirmDeleteModal
            :show="deleteModal.show"
            title="Delete Category"
            :item-name="deleteModal.category?.name || ''"
            description="This will permanently remove this category and its association with tasks."
            :loading="deleteModal.deleting"
            @close="deleteModal.show = false"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, reactive } from "vue";
import { Head, Link, router } from "@inertiajs/vue3";
import AuthenticatedLayout from "@/Layouts/Authenticated.vue";
import CategoryCard from "@/Components/CategoryCard.vue";
import CategoryStats from "@/Components/CategoryStats.vue";
import ConfirmDeleteModal from "@/Components/ConfirmDeleteModal.vue";
import Pagination from "@/Components/Pagination.vue";

const props = defineProps({
    categories: { type: Object, required: true },
    stats: { type: Object, default: null },
    filters: { type: Object, default: () => ({}) },
});

const search = ref(props.filters.search || "");
const currentSearch = ref(props.filters.search || "");

let searchTimeout = null;

function debouncedSearch() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        applySearch();
    }, 300);
}

function applySearch() {
    currentSearch.value = search.value;
    const params = {};
    if (search.value) params.search = search.value;

    router.get(route("categories.index"), params, {
        preserveScroll: true,
        preserveState: true,
    });
}

const deleteModal = reactive({
    show: false,
    category: null,
    deleting: false,
});

function openDeleteModal(category) {
    deleteModal.category = category;
    deleteModal.show = true;
}

function confirmDelete() {
    if (!deleteModal.category) return;
    deleteModal.deleting = true;
    router.delete(route("categories.destroy", deleteModal.category.uuid), {
        onSuccess: () => {
            deleteModal.show = false;
            deleteModal.deleting = false;
            deleteModal.category = null;
        },
        onError: () => {
            deleteModal.deleting = false;
        },
    });
}
</script>
