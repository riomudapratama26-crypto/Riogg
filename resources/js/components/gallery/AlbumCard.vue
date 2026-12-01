<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { CalendarDays, Images } from '@lucide/vue';
import { show as albumShow } from '@/actions/App/Http/Controllers/Frontend/AlbumController';
import { assetUrl } from '@/types/gallery';
import type { Album } from '@/types/gallery';

const props = defineProps<{
    album: Album;
}>();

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
</script>

<template>
    <Link
        :href="albumShow.url(props.album.slug)"
        class="group block overflow-hidden rounded-xl border border-border bg-card transition-shadow hover:shadow-lg focus-visible:ring-2 focus-visible:ring-ring"
    >
        <div class="aspect-4/3 overflow-hidden bg-muted">
            <img
                v-if="coverUrl"
                :src="coverUrl"
                :alt="props.album.title"
                loading="lazy"
                class="size-full object-cover transition-transform duration-300 group-hover:scale-105"
            />
            <div
                v-else
                class="flex size-full items-center justify-center bg-linear-to-br from-primary/15 to-accent text-muted-foreground"
            >
                <Images class="size-10" />
            </div>
        </div>
        <div class="flex flex-col gap-2 p-4">
            <p
                v-if="props.album.category"
                class="text-xs font-medium tracking-wide text-primary uppercase"
            >
                {{ props.album.category.name }}
            </p>
            <h3 class="line-clamp-2 font-semibold group-hover:text-primary">
                {{ props.album.title }}
            </h3>
            <div
                class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted-foreground"
            >
                <span class="inline-flex items-center gap-1.5">
                    <CalendarDays class="size-3.5" />
                    {{ eventDate }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <Images class="size-3.5" />
                    {{ props.album.photos_count ?? 0 }} foto
                </span>
            </div>
        </div>
    </Link>
</template>
