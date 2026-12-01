<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, CalendarDays, Check, Share2 } from '@lucide/vue';
import { index as postIndex } from '@/actions/App/Http/Controllers/Frontend/PostController';
import PublicLayout from '@/layouts/PublicLayout.vue';
import { assetUrl } from '@/types/gallery';
import type { Post } from '@/types/gallery';

defineOptions({
    layout: PublicLayout,
});

const props = defineProps<{
    post: Post;
}>();

const copied = ref(false);

const coverUrl = computed(() => assetUrl(props.post.cover_image_path));

const publishedAt = computed(() => {
    if (!props.post.published_at) {
        return 'Belum dipublikasikan';
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }).format(new Date(props.post.published_at));
});

async function sharePost(): Promise<void> {
    const shareData = {
        title: props.post.title,
        url: window.location.href,
    };

    const navigatorWithShare = navigator as Navigator & {
        share?: (data: { title?: string; url?: string }) => Promise<void>;
    };

    if (navigatorWithShare.share) {
        await navigatorWithShare.share(shareData);
        return;
    }

    await navigator.clipboard.writeText(shareData.url);
    copied.value = true;
}
</script>

<template>
    <Head :title="props.post.title" />

    <article class="mx-auto w-full max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <Link
            :href="postIndex.url()"
            class="inline-flex items-center gap-2 text-sm font-medium text-muted-foreground transition-colors hover:text-primary"
        >
            <ArrowLeft class="size-4" />
            Kembali ke berita
        </Link>

        <header class="mt-6">
            <p
                class="inline-flex items-center gap-1.5 text-sm text-muted-foreground"
            >
                <CalendarDays class="size-4" />
                {{ publishedAt }}
            </p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">
                {{ props.post.title }}
            </h1>
            <p
                v-if="props.post.excerpt"
                class="mt-3 text-lg text-muted-foreground"
            >
                {{ props.post.excerpt }}
            </p>
        </header>

        <div
            v-if="coverUrl"
            class="mt-6 aspect-video overflow-hidden rounded-xl border border-border bg-muted"
        >
            <img
                :src="coverUrl"
                :alt="props.post.title"
                class="size-full object-cover"
            />
        </div>

        <div class="mt-6 flex items-center gap-3 border-b border-border pb-4">
            <button
                type="button"
                class="inline-flex h-9 items-center gap-2 rounded-md border border-border px-3 text-sm font-medium transition-colors hover:bg-accent"
                @click="sharePost"
            >
                <Check v-if="copied" class="size-4 text-green-600" />
                <Share2 v-else class="size-4" />
                {{ copied ? 'Tautan disalin' : 'Bagikan' }}
            </button>
        </div>

        <div
            class="mt-6 text-base leading-8 whitespace-pre-line text-foreground"
        >
            {{ props.post.body }}
        </div>
    </article>
</template>
