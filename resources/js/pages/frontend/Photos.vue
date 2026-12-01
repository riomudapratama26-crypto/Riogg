<script setup lang="ts">
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { index as photoIndex } from '@/actions/App/Http/Controllers/Frontend/PhotoController';
import FilterBar from '@/components/gallery/FilterBar.vue';
import Lightbox from '@/components/gallery/Lightbox.vue';
import Pagination from '@/components/gallery/Pagination.vue';
import PhotoGrid from '@/components/gallery/PhotoGrid.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { Category, Filters, Paginated, Photo } from '@/types/gallery';

defineOptions({
    layout: PublicLayout,
});

const props = defineProps<{
    photos: Paginated<Photo>;
    categories: Category[];
    years: number[];
    filters: Filters;
}>();

const lightboxIndex = ref<number | null>(null);

function openPhoto(photo: Photo): void {
    const index = props.photos.data.findIndex((item) => item.id === photo.id);

    lightboxIndex.value = index >= 0 ? index : null;
}

function changeFilters(filters: Filters): void {
    lightboxIndex.value = null;
    router.get(photoIndex.url(), filters, {
        preserveState: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Galeri Foto" />

    <div class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6">
            <p
                class="text-xs font-semibold tracking-wide text-primary uppercase"
            >
                Dokumentasi visual
            </p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight">Galeri Foto</h1>
            <p class="mt-2 text-muted-foreground">
                Jelajahi momen-momen kegiatan sekolah melalui koleksi foto kami.
            </p>
        </div>

        <FilterBar
            :categories="props.categories"
            :years="props.years"
            :filters="props.filters"
            @change="changeFilters"
        />

        <p class="mt-5 text-sm text-muted-foreground">
            Menampilkan {{ props.photos.from ?? 0 }}–{{
                props.photos.to ?? 0
            }}
            dari {{ props.photos.total }} foto
        </p>

        <div class="mt-4">
            <PhotoGrid :photos="props.photos.data" @open="openPhoto" />
        </div>

        <Lightbox
            :photos="props.photos.data"
            :open-index="lightboxIndex"
            @close="lightboxIndex = null"
            @update:open-index="lightboxIndex = $event"
        />

        <div class="mt-8">
            <Pagination :links="props.photos.links" />
        </div>
    </div>
</template>
