<script setup lang="ts">
import { computed } from 'vue';
import { Play } from '@lucide/vue';
import { assetUrl } from '@/types/gallery';
import type { Video } from '@/types/gallery';

const props = defineProps<{
    video: Video;
}>();

const isYouTube = computed(() =>
    props.video.source_type.toLowerCase().includes('youtube'),
);

const youtubeId = computed(() => {
    const url = props.video.video_url ?? '';
    const match = url.match(
        /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([\w-]{11})/,
    );

    return match?.[1] ?? '';
});

const embedUrl = computed(() =>
    youtubeId.value ? `https://www.youtube.com/embed/${youtubeId.value}` : '',
);

const posterUrl = computed(() => assetUrl(props.video.thumbnail_path));

const fileUrl = computed(() => assetUrl(props.video.file_path));

const eventDate = computed(() => {
    if (!props.video.event_date) {
        return '';
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date(props.video.event_date));
});
</script>

<template>
    <article class="overflow-hidden rounded-xl border border-border bg-card">
        <div class="aspect-video overflow-hidden bg-muted">
            <iframe
                v-if="embedUrl"
                :src="embedUrl"
                :title="props.video.title"
                loading="lazy"
                allow="
                    accelerometer;
                    autoplay;
                    clipboard-write;
                    encrypted-media;
                    gyroscope;
                    picture-in-picture;
                "
                allowfullscreen
                class="size-full"
            />

            <video
                v-else-if="fileUrl"
                controls
                :poster="posterUrl || undefined"
                class="size-full bg-black object-contain"
            >
                <source :src="fileUrl" />
                Browser Anda tidak mendukung pemutaran video.
            </video>

            <div v-else-if="posterUrl" class="relative size-full">
                <img
                    :src="posterUrl"
                    :alt="props.video.title"
                    loading="lazy"
                    class="size-full object-cover"
                />
                <span
                    class="absolute inset-0 flex items-center justify-center bg-black/30"
                >
                    <Play class="size-10 fill-white text-white" />
                </span>
            </div>

            <div
                v-else
                class="flex size-full items-center justify-center bg-linear-to-br from-primary/15 to-accent"
            >
                <Play class="size-10 text-muted-foreground" />
            </div>
        </div>

        <div class="flex flex-col gap-2 p-4">
            <h3 class="font-semibold">{{ props.video.title }}</h3>
            <p
                v-if="props.video.description"
                class="line-clamp-2 text-sm text-muted-foreground"
            >
                {{ props.video.description }}
            </p>
            <p v-if="eventDate" class="text-xs text-muted-foreground">
                {{ eventDate }}
            </p>
        </div>
    </article>
</template>
