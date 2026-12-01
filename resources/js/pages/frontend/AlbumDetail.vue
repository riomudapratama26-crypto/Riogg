<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, CalendarDays, Images } from '@lucide/vue';
import { index as albumIndex } from '@/actions/App/Http/Controllers/Frontend/AlbumController';
import Lightbox from '@/components/gallery/Lightbox.vue';
import PhotoGrid from '@/components/gallery/PhotoGrid.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import { assetUrl } from '@/types/gallery';
import type { Album, Photo } from '@/types/gallery';

defineOptions({
    layout: PublicLayout,
});

const props = defineProps<{
    album: Album;
    photos: Photo[];
}>();

const lightboxIndex = ref<number | null>(null);

const coverUrl = computed(() => assetUrl(props.album.cover_photo_path));

const eventDate = computed(() => {
    if (!props.album.event_date) {
        return 'Tanggal tidak ditentukan';
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date(props.album.event_date));
});

function openPhoto(photo: Photo): void {
    const index = props.photos.findIndex((item) => item.id === photo.id);

    lightboxIndex.value = index >= 0 ? index : null;
}
</script>

<template>
    <Head :title="`Album ${props.album.title}`" />

    <div class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <Link
            :href="albumIndex.url()"
            class="inline-flex items-center gap-2 text-sm font-medium text-muted-foreground transition-colors hover:text-primary"
        >
            <ArrowLeft class="size-4" />
            Kembali ke daftar album
        </Link>

        <header
            class="mt-6 overflow-hidden rounded-xl border border-border bg-card"
        >
            <div v-if="coverUrl" class="aspect-[3/1] overflow-hidden bg-muted">
                <img
                    :src="coverUrl"
                    :alt="props.album.title"
                    class="size-full object-cover"
                />
            </div>
            <div
                class="flex flex-col gap-3 p-6 sm:flex-row sm:items-end sm:justify-between"
            >
                <div>
                    <p
                        v-if="props.album.category"
                        class="text-xs font-semibold tracking-wide text-primary uppercase"
                    >
                        {{ props.album.category.name }}
                    </p>
                    <h1 class="mt-1 text-3xl font-bold tracking-tight">
                        {{ props.album.title }}
                    </h1>
                    <p
                        v-if="props.album.description"
                        class="mt-2 max-w-2xl text-muted-foreground"
                    >
                        {{ props.album.description }}
                    </p>
                </div>
                <div class="flex flex-wrap gap-4 text-sm text-muted-foreground">
                    <span class="inline-flex items-center gap-1.5">
                        <CalendarDays class="size-4" />
                        {{ eventDate }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <Images class="size-4" />
                        {{ props.album.photos_count ?? props.photos.length }}
                        foto
                    </span>
                </div>
            </div>
        </header>

        <section class="mt-8">
            <h2 class="mb-4 text-xl font-semibold">Foto dalam album</h2>
            <PhotoGrid :photos="props.photos" @open="openPhoto" />
        </section>

        <Lightbox
            :photos="props.photos"
            :open-index="lightboxIndex"
            @close="lightboxIndex = null"
            @update:open-index="lightboxIndex = $event"
        />
    </div>
</template>
