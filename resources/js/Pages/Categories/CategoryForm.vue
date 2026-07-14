<template>
    <form @submit.prevent="submit">
        <div class="flex flex-col lg:flex-row gap-8">
            <div class="flex-1 space-y-6">
                <div class="space-y-1.5">
                    <label for="name" class="text-sm font-medium text-on-surface">Name</label>
                    <input
                        id="name"
                        v-model="form.name"
                        class="w-full rounded-xl border-2 px-4 py-3 text-sm outline-none transition-all duration-200 placeholder:text-on-surface-variant/50"
                        :class="form.errors.name ? 'border-error bg-error-container/10 focus:ring-2 focus:ring-error/30' : 'border-outline-variant bg-surface-container-low focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-on-surface-variant'"
                        placeholder="e.g. Work, Personal, Design"
                    />
                    <p v-if="form.errors.name" class="text-xs text-error font-medium flex items-center gap-1 mt-1">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        {{ form.errors.name }}
                    </p>
                </div>

                <div class="space-y-1.5">
                    <label for="description" class="text-sm font-medium text-on-surface">Description</label>
                    <textarea
                        id="description"
                        v-model="form.description"
                        rows="3"
                        class="w-full rounded-xl border-2 px-4 py-3 text-sm outline-none transition-all duration-200 placeholder:text-on-surface-variant/50 resize-none"
                        :class="form.errors.description ? 'border-error bg-error-container/10 focus:ring-2 focus:ring-error/30' : 'border-outline-variant bg-surface-container-low focus:ring-2 focus:ring-primary/20 focus:border-primary hover:border-on-surface-variant'"
                        placeholder="Brief description of this category..."
                    ></textarea>
                    <p v-if="form.errors.description" class="text-xs text-error font-medium flex items-center gap-1 mt-1">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        {{ form.errors.description }}
                    </p>
                </div>

                <div class="space-y-3">
                    <label class="text-sm font-medium text-on-surface">Color</label>
                    <div class="flex flex-wrap gap-2 mt-2">
                        <button
                            v-for="c in colors"
                            :key="c.value"
                            type="button"
                            @click="form.color = c.value"
                            class="w-full aspect-square rounded-full flex items-center justify-center transition-all duration-200 max-w-[30px] cursor-pointer"
                            :class="form.color === c.value ? 'ring-2 ring-offset-2 ring-offset-surface-container-lowest scale-105' : 'hover:scale-105 opacity-70 hover:opacity-100'"
                            :style="{ backgroundColor: c.value, '--tw-ring-color': c.value }"
                            :title="c.label"
                        >
                            <span v-if="form.color === c.value" class="material-symbols-outlined text-white text-lg drop-shadow-sm">check</span>
                        </button>
                    </div>
                    <p v-if="form.errors.color" class="text-xs text-error font-medium flex items-center gap-1 mt-1">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        {{ form.errors.color }}
                    </p>
                </div>

                <div class="space-y-3">
                    <label class="text-sm font-medium text-on-surface">Icon</label>
                    <div class="flex flex-wrap gap-2 mt-2">
                        <button
                            v-for="ic in icons"
                            :key="ic.value"
                            type="button"
                            @click="form.icon = ic.value"
                            class="flex flex-col items-center gap-1 rounded-xl border-2 p-3 transition-all duration-200 w-[71px] cursor-pointer"
                            :class="form.icon === ic.value ? 'border-primary bg-primary-container/20 text-primary' : 'border-outline-variant bg-surface-container-low text-on-surface-variant hover:border-on-surface-variant hover:bg-surface-container-high'"
                        >
                            <span class="material-symbols-outlined text-[22px]">{{ ic.value }}</span>
                            <span class="text-[10px] font-medium">{{ ic.label }}</span>
                        </button>
                    </div>
                    <p v-if="form.errors.icon" class="text-xs text-error font-medium flex items-center gap-1 mt-1">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        {{ form.errors.icon }}
                    </p>
                </div>
            </div>

            <div class="lg:w-80 xl:w-96">
                <div class="space-y-6">
                    <CategoryPreview
                        :name="form.name"
                        :description="form.description"
                        :color="form.color"
                        :icon="form.icon"
                    />

                    <div class="hidden lg:block rounded-2xl border border-outline-variant/50 bg-surface-container-low p-4">
                        <p class="text-xs font-medium text-on-surface-variant/60 uppercase tracking-wider mb-2">Form Tips</p>
                        <ul class="space-y-2 text-xs text-on-surface-variant/80">
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-[14px] text-primary mt-0.5">lightbulb</span>
                                Choose a descriptive name that reflects the purpose.
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-[14px] text-primary mt-0.5">palette</span>
                                Pick a color that helps visually identify the category.
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-[14px] text-primary mt-0.5">add_notes</span>
                                Add a description to help team members understand the context.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative lg:relative z-30 mt-10 border-t lg:border-t-0 border-outline-variant/50 bg-surface lg:bg-transparent px-4 py-3 lg:p-0 flex items-center justify-between lg:justify-end gap-3 lg:col-span-full">
            <div class="lg:absolute lg:left-0 lg:bottom-0">
                <Link
                    :href="route('categories.index')"
                    class="p-4 text-sm font-medium rounded-xl border border-outline-variant text-on-surface hover:bg-surface-container-high transition-colors"
                >
                    Cancel
                </Link>
            </div>
            <button
                type="submit"
                :disabled="form.processing"
                class="px-6 py-4 text-sm font-semibold cursor-pointer rounded-xl bg-primary text-on-primary hover:brightness-110 active:brightness-90 transition-all disabled:opacity-50 shadow-sm flex items-center gap-2"
            >
                <svg v-if="form.processing" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                </svg>
                {{ isEditing ? "Update Category" : "Create Category" }}
            </button>
        </div>
    </form>
</template>

<script setup>
import { computed } from "vue";
import { useForm, Link } from "@inertiajs/vue3";
import CategoryPreview from "@/Components/CategoryPreview.vue";

const props = defineProps({
    category: { type: Object, default: null },
    colors: { type: Array, default: () => [] },
    icons: { type: Array, default: () => [] },
});

const isEditing = computed(() => !!props.category);

const form = useForm({
    name: props.category?.name || "",
    description: props.category?.description || "",
    icon: props.category?.icon || props.icons[0]?.value || "work",
    color: props.category?.color || props.colors[0]?.value || "#00685f",
});

function submit() {
    if (isEditing.value) {
        form.put(route("categories.update", props.category.uuid));
    } else {
        form.post(route("categories.store"));
    }
}
</script>
