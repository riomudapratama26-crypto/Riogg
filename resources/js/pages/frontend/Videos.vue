<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Pagination from '@/components/gallery/Pagination.vue';
import VideoCard from '@/components/gallery/VideoCard.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { Paginated, Video } from '@/types/gallery';

defineOptions({
    layout: PublicLayout,
});

const props = defineProps<{
    videos: Paginated<Video>;
}>();
</script>

<template>
    <Head title="Galeri Video" />

    <div class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6">
            <p
                class="text-xs font-semibold tracking-wide text-primary uppercase"
            >
                Dokumentasi visual
            </p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight">Galeri Video</h1>
            <p class="mt-2 text-muted-foreground">
                Saksikan rekaman kegiatan dan prestasi sekolah kami.
            </p>
        </div>

        <p class="text-sm text-muted-foreground">
            Menampilkan {{ props.videos.from ?? 0 }}–{{
                props.videos.to ?? 0
            }}
            dari {{ props.videos.total }} video
        </p>

        <div
            v-if="props.videos.data.length"
            class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
        >
            <VideoCard
                v-for="video in props.videos.data"
                :key="video.id"
                :video="video"
            />
        </div>
        <div
            v-else
            class="mt-4 rounded-xl border border-dashed border-border bg-card p-10 text-center text-sm text-muted-foreground"
        >
            Belum ada video yang dipublikasikan.
        </div>

        <div class="mt-8">
            <Pagination :links="props.videos.links" />
        </div>
    </div>
</template>
