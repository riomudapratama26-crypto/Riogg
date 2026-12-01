<script setup lang="ts">
import { reactive, watch } from 'vue';
import { RotateCcw, Search } from '@lucide/vue';
import type { Category, Filters } from '@/types/gallery';

const props = defineProps<{
    categories: Category[];
    years: number[];
    filters: Filters;
}>();

const emit = defineEmits<{
    change: [filters: Filters];
}>();

const form = reactive({
    search: '',
    category: '',
    year: '',
});

watch(
    () => props.filters,
    (filters) => {
        form.search = filters.search ?? '';
        form.category =
            filters.category === undefined || filters.category === null
                ? ''
                : String(filters.category);
        form.year =
            filters.year === undefined || filters.year === null
                ? ''
                : String(filters.year);
    },
    { immediate: true },
);

function submit(): void {
    const nextFilters: Filters = {};

    if (form.search.trim()) {
        nextFilters.search = form.search.trim();
    }
    if (form.category) {
        nextFilters.category = form.category;
    }
    if (form.year) {
        nextFilters.year = form.year;
    }

    emit('change', nextFilters);
}

function reset(): void {
    form.search = '';
    form.category = '';
    form.year = '';
    emit('change', {});
}
</script>

<template>
    <form
        class="rounded-xl border border-border bg-card p-4"
        @submit.prevent="submit"
    >
        <div class="grid gap-3 sm:grid-cols-[1fr_auto_auto_auto] sm:items-end">
            <label class="flex flex-col gap-1.5 text-sm">
                <span class="font-medium">Cari</span>
                <span class="relative">
                    <Search
                        class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <input
                        v-model="form.search"
                        type="search"
                        placeholder="Cari judul atau kata kunci..."
                        class="h-9 w-full rounded-md border border-border bg-background pr-3 pl-9 text-sm outline-none placeholder:text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring"
                    />
                </span>
            </label>

            <label class="flex flex-col gap-1.5 text-sm">
                <span class="font-medium">Kategori</span>
                <select
                    v-model="form.category"
                    class="h-9 min-w-40 rounded-md border border-border bg-background px-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    @change="submit"
                >
                    <option value="">Semua kategori</option>
                    <option
                        v-for="category in props.categories"
                        :key="category.id"
                        :value="category.id"
                    >
                        {{ category.name }}
                    </option>
                </select>
            </label>

            <label class="flex flex-col gap-1.5 text-sm">
                <span class="font-medium">Tahun</span>
                <select
                    v-model="form.year"
                    class="h-9 min-w-32 rounded-md border border-border bg-background px-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    @change="submit"
                >
                    <option value="">Semua tahun</option>
                    <option
                        v-for="year in props.years"
                        :key="year"
                        :value="year"
                    >
                        {{ year }}
                    </option>
                </select>
            </label>

            <div class="flex gap-2">
                <button
                    type="submit"
                    class="inline-flex h-9 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
                >
                    Terapkan
                </button>
                <button
                    type="button"
                    class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md border border-border px-3 text-sm font-medium transition-colors hover:bg-accent"
                    @click="reset"
                >
                    <RotateCcw class="size-4" />
                    Reset
                </button>
            </div>
        </div>
    </form>
</template>
