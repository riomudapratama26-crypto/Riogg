<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    Camera,
    FolderOpen,
    Images,
    Newspaper,
    Users,
    Video,
} from '@lucide/vue';
import { index as albumsIndex } from '@/routes/admin/albums';
import { index as categoriesIndex } from '@/routes/admin/categories';
import { index as photosIndex } from '@/routes/admin/photos';
import { index as postsIndex } from '@/routes/admin/posts';
import { index as usersIndex } from '@/routes/admin/users';
import { index as videosIndex } from '@/routes/admin/videos';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { dashboard } from '@/routes';
import { assetUrl } from '@/types/gallery';
import type { AuthUser, Photo } from '@/types/gallery';

defineOptions({
    layout: [
        AdminLayout,
        {
            breadcrumbs: [{ title: 'Dashboard', href: dashboard().url }],
        },
    ],
});

const props = defineProps<{
    stats: {
        categories: number;
        albums: number;
        photos: number;
        videos: number;
        posts: number;
        users: number;
    };
    recentPhotos: Photo[];
}>();

const currentUser = computed<AuthUser | null>(() => {
    return (
        (usePage().props.auth?.user as unknown as
            | AuthUser
            | null
            | undefined) ?? null
    );
});

const canManageUsers = computed(() => currentUser.value?.role === 'admin');

const statItems = computed(() => {
    const items = [
        {
            label: 'Kategori',
            value: props.stats.categories,
            icon: FolderOpen,
            href: categoriesIndex().url,
        },
        {
            label: 'Album',
            value: props.stats.albums,
            icon: Images,
            href: albumsIndex().url,
        },
        {
            label: 'Foto',
            value: props.stats.photos,
            icon: Camera,
            href: photosIndex().url,
        },
        {
            label: 'Video',
            value: props.stats.videos,
            icon: Video,
            href: videosIndex().url,
        },
        {
            label: 'Berita',
            value: props.stats.posts,
            icon: Newspaper,
            href: postsIndex().url,
        },
    ];

    if (canManageUsers.value) {
        items.push({
            label: 'Pengguna',
            value: props.stats.users,
            icon: Users,
            href: usersIndex().url,
        });
    }

    return items;
});

const manageLinks = computed(() => {
    const items = [
        { label: 'Kategori', href: categoriesIndex().url },
        { label: 'Album', href: albumsIndex().url },
        { label: 'Foto', href: photosIndex().url },
        { label: 'Video', href: videosIndex().url },
        { label: 'Berita', href: postsIndex().url },
    ];

    if (canManageUsers.value) {
        items.push({ label: 'Pengguna', href: usersIndex().url });
    }

    return items;
});

function formatDate(value?: string | null): string {
    if (!value) {
        return '-';
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    }).format(new Date(value));
}
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-col gap-6 p-4 sm:p-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Ringkasan konten dan aktivitas galeri sekolah.
            </p>
        </div>

        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <Link
                v-for="item in statItems"
                :key="item.label"
                :href="item.href"
                class="flex items-center gap-4 rounded-xl border border-border bg-card p-5 transition-colors hover:bg-accent/50"
            >
                <span
                    class="flex size-11 items-center justify-center rounded-lg bg-primary/10 text-primary"
                >
                    <component :is="item.icon" class="size-5" />
                </span>
                <span>
                    <span class="block text-2xl font-bold">{{
                        item.value
                    }}</span>
                    <span class="text-sm text-muted-foreground">{{
                        item.label
                    }}</span>
                </span>
            </Link>
        </section>

        <section class="rounded-xl border border-border bg-card p-5">
            <h2 class="text-lg font-semibold">Akses Cepat</h2>
            <div class="mt-4 flex flex-wrap gap-2">
                <Link
                    v-for="item in manageLinks"
                    :key="item.label"
                    :href="item.href"
                    class="rounded-md border border-border px-3 py-1.5 text-sm font-medium transition-colors hover:bg-accent"
                >
                    Kelola {{ item.label }}
                </Link>
            </div>
        </section>

        <section
            class="overflow-hidden rounded-xl border border-border bg-card"
        >
            <div class="border-b border-border p-5">
                <h2 class="text-lg font-semibold">Foto Terbaru</h2>
                <p class="text-sm text-muted-foreground">
                    Beberapa foto terakhir yang ditambahkan ke galeri.
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead
                        class="bg-muted/50 text-xs text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-5 py-3 font-medium">Foto</th>
                            <th class="px-5 py-3 font-medium">Judul</th>
                            <th class="px-5 py-3 font-medium">Album</th>
                            <th class="px-5 py-3 font-medium">Dilihat</th>
                            <th class="px-5 py-3 font-medium">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr v-for="photo in props.recentPhotos" :key="photo.id">
                            <td class="px-5 py-3">
                                <img
                                    :src="
                                        assetUrl(
                                            photo.thumbnail_path ||
                                                photo.file_path,
                                        )
                                    "
                                    :alt="photo.title || `Foto ${photo.id}`"
                                    class="h-10 w-14 rounded-md object-cover"
                                />
                            </td>
                            <td class="px-5 py-3 font-medium">
                                {{ photo.title || 'Tanpa judul' }}
                            </td>
                            <td class="px-5 py-3 text-muted-foreground">
                                {{ photo.album?.title ?? '-' }}
                            </td>
                            <td class="px-5 py-3 text-muted-foreground">
                                {{ photo.views_count }}
                            </td>
                            <td class="px-5 py-3 text-muted-foreground">
                                {{ formatDate(photo.taken_at) }}
                            </td>
                        </tr>
                        <tr v-if="!props.recentPhotos.length">
                            <td
                                colspan="5"
                                class="px-5 py-8 text-center text-muted-foreground"
                            >
                                Belum ada foto.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
