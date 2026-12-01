<script setup lang="ts">
import { assetUrl } from '@/types/gallery';
import type { Photo } from '@/types/gallery';

const props = defineProps<{
    photos: Photo[];
}>();

const emit = defineEmits<{
    open: [photo: Photo];
}>();

const imageFor = (photo: Photo): string =>
    assetUrl(photo.thumbnail_path || photo.file_path);
</script>

<template>
    <div
        v-if="props.photos.length"
        class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4"
    >
        <button
            v-for="photo in props.photos"
            :key="photo.id"
            type="button"
            class="group relative aspect-4/3 overflow-hidden rounded-xl border border-border bg-muted text-left focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background"
            @click="emit('open', photo)"
        >
            <img
                :src="imageFor(photo)"
                :alt="photo.title || `Foto ${photo.id}`"
                loading="lazy"
                class="size-full object-cover transition-transform duration-300 group-hover:scale-105"
            />
            <div
                class="absolute inset-x-0 bottom-0 bg-linear-to-t from-black/80 via-black/40 to-transparent p-3 pt-10"
            >
                <p class="line-clamp-1 text-sm font-medium text-white">
                    {{ photo.title || 'Tanpa judul' }}
                </p>
                <p
                    v-if="photo.caption"
                    class="line-clamp-1 text-xs text-white/75"
                >
                    {{ photo.caption }}
                </p>
            </div>
        </button>
    </div>

    <div
        v-else
        class="rounded-xl border border-dashed border-border bg-card p-10 text-center text-sm text-muted-foreground"
    >
        Belum ada foto untuk ditampilkan.
    </div>
</template>
