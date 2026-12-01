<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { index as albumIndex } from '@/actions/App/Http/Controllers/Frontend/AlbumController';
import AlbumCard from '@/components/gallery/AlbumCard.vue';
import FilterBar from '@/components/gallery/FilterBar.vue';
import Pagination from '@/components/gallery/Pagination.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { Album, Category, Filters, Paginated } from '@/types/gallery';

defineOptions({
    layout: PublicLayout,
});

const props = defineProps<{
    albums: Paginated<Album>;
    categories: Category[];
    years: number[];
    filters: Filters;
}>();

function changeFilters(filters: Filters): void {
    router.get(albumIndex.url(), filters, {
        preserveState: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Album Kegiatan" />

    <div class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6">
            <p
                class="text-xs font-semibold tracking-wide text-primary uppercase"
            >
                Arsip kegiatan
            </p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight">
                Album Kegiatan
            </h1>
            <p class="mt-2 text-muted-foreground">
                Kumpulan album dokumentasi kegiatan akademik dan ekstrakurikuler
                sekolah.
            </p>
        </div>

        <FilterBar
            :categories="props.categories"
            :years="props.years"
            :filters="props.filters"
            @change="changeFilters"
        />

        <p class="mt-5 text-sm text-muted-foreground">
            Menampilkan {{ props.albums.from ?? 0 }}–{{
                props.albums.to ?? 0
            }}
            dari {{ props.albums.total }} album
        </p>

        <div
            v-if="props.albums.data.length"
            class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4"
        >
            <AlbumCard
                v-for="album in props.albums.data"
                :key="album.id"
                :album="album"
            />
        </div>
        <div
            v-else
            class="mt-4 rounded-xl border border-dashed border-border bg-card p-10 text-center text-sm text-muted-foreground"
        >
            Tidak ada album yang sesuai dengan filter.
        </div>

        <div class="mt-8">
            <Pagination :links="props.albums.links" />
        </div>
    </div>
</template>
