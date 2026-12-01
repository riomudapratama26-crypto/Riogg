<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Pagination from '@/components/gallery/Pagination.vue';
import PostCard from '@/components/gallery/PostCard.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { Paginated, Post } from '@/types/gallery';

defineOptions({
    layout: PublicLayout,
});

const props = defineProps<{
    posts: Paginated<Post>;
}>();
</script>

<template>
    <Head title="Berita Sekolah" />

    <div class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6">
            <p
                class="text-xs font-semibold tracking-wide text-primary uppercase"
            >
                Informasi sekolah
            </p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight">
                Berita Sekolah
            </h1>
            <p class="mt-2 text-muted-foreground">
                Informasi terbaru, pengumuman, dan kisah prestasi dari
                lingkungan sekolah.
            </p>
        </div>

        <p class="text-sm text-muted-foreground">
            Menampilkan {{ props.posts.from ?? 0 }}–{{
                props.posts.to ?? 0
            }}
            dari {{ props.posts.total }} berita
        </p>

        <div
            v-if="props.posts.data.length"
            class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
        >
            <PostCard
                v-for="post in props.posts.data"
                :key="post.id"
                :post="post"
            />
        </div>
        <div
            v-else
            class="mt-4 rounded-xl border border-dashed border-border bg-card p-10 text-center text-sm text-muted-foreground"
        >
            Belum ada berita yang dipublikasikan.
        </div>

        <div class="mt-8">
            <Pagination :links="props.posts.links" />
        </div>
    </div>
</template>
