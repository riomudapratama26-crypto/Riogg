<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, Camera, Film, Images, Newspaper } from '@lucide/vue';
import { index as albumIndex } from '@/actions/App/Http/Controllers/Frontend/AlbumController';
import { index as photoIndex } from '@/actions/App/Http/Controllers/Frontend/PhotoController';
import { index as postIndex } from '@/actions/App/Http/Controllers/Frontend/PostController';
import AlbumCard from '@/components/gallery/AlbumCard.vue';
import Lightbox from '@/components/gallery/Lightbox.vue';
import PhotoGrid from '@/components/gallery/PhotoGrid.vue';
import PostCard from '@/components/gallery/PostCard.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import { assetUrl } from '@/types/gallery';
import type { Album, Photo, Post, SchoolProfile } from '@/types/gallery';

defineOptions({
    layout: PublicLayout,
});

const props = defineProps<{
    featuredPhotos: Photo[];
    latestAlbums: Album[];
    latestPosts: Post[];
    stats: {
        albums: number;
        photos: number;
        videos: number;
        posts: number;
    };
}>();

const page = usePage();
const lightboxIndex = ref<number | null>(null);

const schoolProfile = computed<SchoolProfile | undefined>(
    () => page.props.schoolProfile as SchoolProfile | undefined,
);

const heroStyle = computed(() => {
    const image = assetUrl(schoolProfile.value?.hero_image_path);

    return image
        ? {
              backgroundImage: `linear-gradient(90deg, rgba(0,0,0,0.72), rgba(0,0,0,0.35)), url('${image}')`,
          }
        : {};
});

const statItems = computed(() => [
    { label: 'Album Kegiatan', value: props.stats.albums, icon: Images },
    { label: 'Foto', value: props.stats.photos, icon: Camera },
    { label: 'Video', value: props.stats.videos, icon: Film },
    { label: 'Berita', value: props.stats.posts, icon: Newspaper },
]);

function openPhoto(photo: Photo): void {
    const index = props.featuredPhotos.findIndex(
        (item) => item.id === photo.id,
    );

    lightboxIndex.value = index >= 0 ? index : null;
}
</script>

<template>
    <Head title="Beranda" />

    <div>
        <section
            class="flex min-h-[420px] items-center bg-primary bg-cover bg-center text-white"
            :style="heroStyle"
        >
            <div class="mx-auto w-full max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
                <p
                    class="text-sm font-semibold tracking-[0.2em] text-white/80 uppercase"
                >
                    Selamat datang di website resmi sekolah
                </p>
                <h1
                    class="mt-4 max-w-3xl text-3xl font-bold tracking-tight sm:text-4xl lg:text-5xl"
                >
                    {{ schoolProfile?.school_name || 'Sekolah Kami' }}
                </h1>
                <p
                    v-if="schoolProfile?.tagline"
                    class="mt-4 max-w-2xl text-lg text-white/85"
                >
                    {{ schoolProfile.tagline }}
                </p>
                <p
                    v-else-if="schoolProfile?.about"
                    class="mt-4 max-w-2xl text-base text-white/85"
                >
                    {{ schoolProfile.about }}
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <Link
                        :href="photoIndex.url()"
                        class="inline-flex h-10 items-center gap-2 rounded-md bg-white px-5 text-sm font-semibold text-primary transition-colors hover:bg-white/90"
                    >
                        Lihat Galeri Foto
                        <ArrowRight class="size-4" />
                    </Link>
                    <Link
                        :href="albumIndex.url()"
                        class="inline-flex h-10 items-center gap-2 rounded-md border border-white/60 px-5 text-sm font-semibold text-white transition-colors hover:bg-white/10"
                    >
                        Jelajahi Album
                    </Link>
                </div>
            </div>
        </section>

        <section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">
                <div
                    v-for="item in statItems"
                    :key="item.label"
                    class="rounded-xl border border-border bg-card p-5"
                >
                    <component :is="item.icon" class="size-6 text-primary" />
                    <p class="mt-3 text-2xl font-bold">{{ item.value }}</p>
                    <p class="text-sm text-muted-foreground">
                        {{ item.label }}
                    </p>
                </div>
            </div>
        </section>

        <section
            v-if="props.featuredPhotos.length"
            class="mx-auto w-full max-w-7xl px-4 pb-12 sm:px-6 lg:px-8"
        >
            <div class="mb-5 flex items-end justify-between gap-4">
                <div>
                    <p
                        class="text-xs font-semibold tracking-wide text-primary uppercase"
                    >
                        Sorotan
                    </p>
                    <h2 class="text-2xl font-bold">Foto Unggulan</h2>
                </div>
                <Link
                    :href="photoIndex.url()"
                    class="inline-flex items-center gap-1 text-sm font-medium text-primary hover:underline"
                >
                    Semua foto <ArrowRight class="size-4" />
                </Link>
            </div>
            <PhotoGrid :photos="props.featuredPhotos" @open="openPhoto" />
            <Lightbox
                :photos="props.featuredPhotos"
                :open-index="lightboxIndex"
                @close="lightboxIndex = null"
                @update:open-index="lightboxIndex = $event"
            />
        </section>

        <section v-if="props.latestAlbums.length" class="bg-muted/30 py-12">
            <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-5 flex items-end justify-between gap-4">
                    <div>
                        <p
                            class="text-xs font-semibold tracking-wide text-primary uppercase"
                        >
                            Dokumentasi
                        </p>
                        <h2 class="text-2xl font-bold">Album Terbaru</h2>
                    </div>
                    <Link
                        :href="albumIndex.url()"
                        class="inline-flex items-center gap-1 text-sm font-medium text-primary hover:underline"
                    >
                        Semua album <ArrowRight class="size-4" />
                    </Link>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <AlbumCard
                        v-for="album in props.latestAlbums"
                        :key="album.id"
                        :album="album"
                    />
                </div>
            </div>
        </section>

        <section
            v-if="props.latestPosts.length"
            class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8"
        >
            <div class="mb-5 flex items-end justify-between gap-4">
                <div>
                    <p
                        class="text-xs font-semibold tracking-wide text-primary uppercase"
                    >
                        Informasi
                    </p>
                    <h2 class="text-2xl font-bold">Berita Terbaru</h2>
                </div>
                <Link
                    :href="postIndex.url()"
                    class="inline-flex items-center gap-1 text-sm font-medium text-primary hover:underline"
                >
                    Semua berita <ArrowRight class="size-4" />
                </Link>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <PostCard
                    v-for="post in props.latestPosts"
                    :key="post.id"
                    :post="post"
                />
            </div>
        </section>

        <section class="mx-auto w-full max-w-7xl px-4 pb-4 sm:px-6 lg:px-8">
            <div
                class="flex flex-col items-start justify-between gap-4 rounded-xl bg-primary p-8 text-primary-foreground sm:flex-row sm:items-center"
            >
                <div>
                    <h2 class="text-xl font-bold">
                        Jelajahi seluruh dokumentasi sekolah
                    </h2>
                    <p class="mt-1 text-sm text-primary-foreground/80">
                        Temukan foto kegiatan, album, dan video terbaru dari
                        lingkungan sekolah kami.
                    </p>
                </div>
                <Link
                    :href="photoIndex.url()"
                    class="inline-flex h-10 shrink-0 items-center gap-2 rounded-md bg-background px-5 text-sm font-semibold text-foreground"
                >
                    Buka Galeri <ArrowRight class="size-4" />
                </Link>
            </div>
        </section>
    </div>
</template>
