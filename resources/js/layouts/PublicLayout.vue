<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Menu, MessageCircle, X } from '@lucide/vue';
import { index as aboutIndex } from '@/actions/App/Http/Controllers/Frontend/AboutController';
import { index as albumIndex } from '@/actions/App/Http/Controllers/Frontend/AlbumController';
import { index as contactIndex } from '@/actions/App/Http/Controllers/Frontend/ContactController';
import { index as photoIndex } from '@/actions/App/Http/Controllers/Frontend/PhotoController';
import { index as postIndex } from '@/actions/App/Http/Controllers/Frontend/PostController';
import { index as videoIndex } from '@/actions/App/Http/Controllers/Frontend/VideoController';
import { dashboard, home, login } from '@/routes';
import { assetUrl } from '@/types/gallery';
import type { AuthUser, SchoolProfile } from '@/types/gallery';

const page = usePage();
const mobileMenuOpen = ref(false);

const fallbackProfile: SchoolProfile = {
    school_name: 'Sekolah Kami',
    tagline: 'Membangun generasi yang unggul dan berkarakter',
};

const schoolProfile = computed<SchoolProfile>(() => {
    return (
        (page.props.schoolProfile as SchoolProfile | undefined) ??
        fallbackProfile
    );
});

const currentUser = computed<AuthUser | null>(() => {
    return (
        (page.props.auth?.user as unknown as AuthUser | null | undefined) ??
        null
    );
});

const canAccessDashboard = computed(() => {
    return ['admin', 'editor'].includes(String(currentUser.value?.role ?? ''));
});

const schoolInitial = computed(() => {
    return (schoolProfile.value.school_name || 'S')
        .trim()
        .charAt(0)
        .toUpperCase();
});

const logoUrl = computed(() => assetUrl(schoolProfile.value.logo_path));

const whatsappUrl = computed(() => {
    const digits = (schoolProfile.value.whatsapp_number ?? '').replace(
        /\D/g,
        '',
    );

    return digits ? `https://wa.me/${digits}` : '';
});

const navigation = computed(() => {
    const items = [
        {
            label: 'Beranda',
            href: home().url,
            current: page.url === home().url,
        },
        {
            label: 'Galeri Foto',
            href: photoIndex.url(),
            current: page.url.startsWith(photoIndex.url()),
        },
        {
            label: 'Album Kegiatan',
            href: albumIndex.url(),
            current: page.url.startsWith(albumIndex.url()),
        },
        {
            label: 'Galeri Video',
            href: videoIndex.url(),
            current: page.url.startsWith(videoIndex.url()),
        },
        {
            label: 'Berita Sekolah',
            href: postIndex.url(),
            current: page.url.startsWith(postIndex.url()),
        },
        {
            label: 'Tentang Sekolah',
            href: aboutIndex.url(),
            current: page.url.startsWith(aboutIndex.url()),
        },
        {
            label: 'Kontak',
            href: contactIndex.url(),
            current: page.url.startsWith(contactIndex.url()),
        },
    ];

    if (canAccessDashboard.value) {
        items.push({
            label: 'Dashboard',
            href: dashboard().url,
            current: page.url.startsWith(dashboard().url),
        });
    }

    return items;
});

const socialLinks = computed(() => {
    return [
        { label: 'Facebook', href: schoolProfile.value.facebook_url ?? '' },
        { label: 'Instagram', href: schoolProfile.value.instagram_url ?? '' },
        { label: 'YouTube', href: schoolProfile.value.youtube_url ?? '' },
    ].filter((item) => item.href);
});

const currentYear = new Date().getFullYear();
</script>

<template>
    <div class="flex min-h-screen flex-col bg-background text-foreground">
        <header
            class="sticky top-0 z-40 border-b border-border bg-background/95 backdrop-blur"
        >
            <div
                class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8"
            >
                <Link
                    :href="home().url"
                    class="flex items-center gap-3"
                    @click="mobileMenuOpen = false"
                >
                    <img
                        v-if="logoUrl"
                        :src="logoUrl"
                        :alt="`Logo ${schoolProfile.school_name}`"
                        class="h-10 w-10 rounded-lg object-contain"
                    />
                    <span
                        v-else
                        class="flex size-10 items-center justify-center rounded-lg bg-primary text-lg font-bold text-primary-foreground"
                    >
                        {{ schoolInitial }}
                    </span>
                    <span class="flex flex-col leading-tight">
                        <span
                            class="text-sm font-semibold tracking-tight sm:text-base"
                            >{{ schoolProfile.school_name }}</span
                        >
                        <span
                            v-if="schoolProfile.tagline"
                            class="hidden text-xs text-muted-foreground sm:block"
                        >
                            {{ schoolProfile.tagline }}
                        </span>
                    </span>
                </Link>

                <nav
                    class="hidden items-center gap-1 lg:flex"
                    aria-label="Navigasi utama"
                >
                    <Link
                        v-for="item in navigation"
                        :key="item.label"
                        :href="item.href"
                        class="rounded-md px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground"
                        :class="{ 'bg-primary/10 text-primary': item.current }"
                    >
                        {{ item.label }}
                    </Link>

                    <Link
                        v-if="!currentUser"
                        :href="login().url"
                        class="ml-2 inline-flex h-9 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
                    >
                        Login
                    </Link>
                </nav>

                <button
                    type="button"
                    class="inline-flex size-9 items-center justify-center rounded-md border border-border text-foreground lg:hidden"
                    :aria-expanded="mobileMenuOpen"
                    aria-label="Buka menu"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                >
                    <X v-if="mobileMenuOpen" class="size-5" />
                    <Menu v-else class="size-5" />
                </button>
            </div>

            <div v-if="mobileMenuOpen" class="border-t border-border lg:hidden">
                <nav
                    class="mx-auto flex w-full max-w-7xl flex-col gap-1 px-4 py-3 sm:px-6"
                    aria-label="Navigasi seluler"
                >
                    <Link
                        v-for="item in navigation"
                        :key="item.label"
                        :href="item.href"
                        class="rounded-md px-3 py-2 text-sm font-medium text-muted-foreground hover:bg-accent hover:text-accent-foreground"
                        :class="{ 'bg-primary/10 text-primary': item.current }"
                        @click="mobileMenuOpen = false"
                    >
                        {{ item.label }}
                    </Link>
                    <Link
                        v-if="!currentUser"
                        :href="login().url"
                        class="mt-1 inline-flex h-9 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground"
                        @click="mobileMenuOpen = false"
                    >
                        Login
                    </Link>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <slot />
        </main>

        <footer class="mt-16 border-t border-border bg-muted/30">
            <div
                class="mx-auto grid w-full max-w-7xl gap-8 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8"
            >
                <div>
                    <div class="flex items-center gap-3">
                        <img
                            v-if="logoUrl"
                            :src="logoUrl"
                            :alt="`Logo ${schoolProfile.school_name}`"
                            class="h-11 w-11 rounded-lg object-contain"
                        />
                        <span
                            v-else
                            class="flex size-11 items-center justify-center rounded-lg bg-primary font-bold text-primary-foreground"
                        >
                            {{ schoolInitial }}
                        </span>
                        <div>
                            <p class="font-semibold">
                                {{ schoolProfile.school_name }}
                            </p>
                            <p
                                v-if="schoolProfile.tagline"
                                class="text-sm text-muted-foreground"
                            >
                                {{ schoolProfile.tagline }}
                            </p>
                        </div>
                    </div>
                    <p
                        v-if="schoolProfile.address"
                        class="mt-4 text-sm leading-relaxed text-muted-foreground"
                    >
                        {{ schoolProfile.address }}
                    </p>
                </div>

                <div>
                    <h2 class="text-sm font-semibold">Kontak</h2>
                    <ul
                        class="mt-4 flex flex-col gap-2 text-sm text-muted-foreground"
                    >
                        <li v-if="schoolProfile.phone">
                            Telepon: {{ schoolProfile.phone }}
                        </li>
                        <li v-if="schoolProfile.email">
                            Email: {{ schoolProfile.email }}
                        </li>
                        <li v-if="schoolProfile.website">
                            Website: {{ schoolProfile.website }}
                        </li>
                    </ul>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a
                            v-for="item in socialLinks"
                            :key="item.label"
                            :href="item.href"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-sm font-medium text-primary hover:underline"
                        >
                            {{ item.label }}
                        </a>
                    </div>
                </div>

                <div>
                    <h2 class="text-sm font-semibold">Hubungi Kami</h2>
                    <p class="mt-4 text-sm text-muted-foreground">
                        Untuk informasi pendaftaran dan kegiatan sekolah,
                        silakan hubungi tim kami.
                    </p>
                    <a
                        v-if="whatsappUrl"
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-4 inline-flex items-center gap-2 rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-green-700"
                    >
                        <MessageCircle class="size-4" />
                        Chat WhatsApp
                    </a>
                </div>
            </div>
            <div
                class="border-t border-border py-5 text-center text-xs text-muted-foreground"
            >
                &copy; {{ currentYear }} {{ schoolProfile.school_name }}.
                Seluruh hak cipta dilindungi.
            </div>
        </footer>
    </div>
</template>
