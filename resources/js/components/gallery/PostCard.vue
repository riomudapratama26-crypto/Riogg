<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { ArrowRight, CalendarDays } from '@lucide/vue';
import { show as postShow } from '@/actions/App/Http/Controllers/Frontend/PostController';
import { assetUrl } from '@/types/gallery';
import type { Post } from '@/types/gallery';

const props = defineProps<{
    post: Post;
}>();

const coverUrl = computed(() => assetUrl(props.post.cover_image_path));

const publishedAt = computed(() => {
    if (!props.post.published_at) {
        return 'Belum dipublikasikan';
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date(props.post.published_at));
});
</script>

<template>
    <Link
        :href="postShow.url(props.post.slug)"
        class="group flex flex-col overflow-hidden rounded-xl border border-border bg-card transition-shadow hover:shadow-lg focus-visible:ring-2 focus-visible:ring-ring"
    >
        <div class="aspect-video overflow-hidden bg-muted">
            <img
                v-if="coverUrl"
                :src="coverUrl"
                :alt="props.post.title"
                loading="lazy"
                class="size-full object-cover transition-transform duration-300 group-hover:scale-105"
            />
            <div
                v-else
                class="flex size-full items-center justify-center bg-linear-to-br from-primary/15 to-accent text-muted-foreground"
            >
                <ArrowRight class="size-8" />
            </div>
        </div>
        <div class="flex flex-1 flex-col gap-2 p-4">
            <p
                class="inline-flex items-center gap-1.5 text-xs text-muted-foreground"
            >
                <CalendarDays class="size-3.5" />
                {{ publishedAt }}
            </p>
            <h3 class="line-clamp-2 font-semibold group-hover:text-primary">
                {{ props.post.title }}
            </h3>
            <p
                v-if="props.post.excerpt"
                class="line-clamp-3 text-sm text-muted-foreground"
            >
                {{ props.post.excerpt }}
            </p>
            <span
                class="mt-auto inline-flex items-center gap-1 pt-2 text-sm font-medium text-primary"
            >
                Baca selengkapnya
                <ArrowRight
                    class="size-4 transition-transform group-hover:translate-x-1"
                />
            </span>
        </div>
    </Link>
</template>
