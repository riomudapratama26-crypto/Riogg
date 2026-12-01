<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Mail, MapPin, Phone } from '@lucide/vue';
import { index as contactIndex } from '@/actions/App/Http/Controllers/Frontend/ContactController';
import PublicLayout from '@/layouts/PublicLayout.vue';
import { assetUrl } from '@/types/gallery';
import type { SchoolProfile } from '@/types/gallery';

defineOptions({
    layout: PublicLayout,
});

const page = usePage();

const schoolProfile = computed<SchoolProfile | undefined>(
    () => page.props.schoolProfile as SchoolProfile | undefined,
);

const logoUrl = computed(() => assetUrl(schoolProfile.value?.logo_path));

const vision = computed(() => {
    return (
        schoolProfile.value?.tagline ||
        'Menjadi sekolah yang unggul, berkarakter, dan berdaya saing global.'
    );
});
</script>

<template>
    <Head title="Tentang Sekolah" />

    <div>
        <section class="border-b border-border bg-muted/30">
            <div class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <p
                    class="text-xs font-semibold tracking-wide text-primary uppercase"
                >
                    Profil sekolah
                </p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight sm:text-4xl">
                    Tentang {{ schoolProfile?.school_name || 'Sekolah Kami' }}
                </h1>
                <p
                    v-if="schoolProfile?.tagline"
                    class="mt-3 max-w-2xl text-lg text-muted-foreground"
                >
                    {{ schoolProfile.tagline }}
                </p>
            </div>
        </section>

        <section
            class="mx-auto grid w-full max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-3 lg:px-8"
        >
            <div class="lg:col-span-2">
                <div class="rounded-xl border border-border bg-card p-6">
                    <div class="flex items-center gap-4">
                        <img
                            v-if="logoUrl"
                            :src="logoUrl"
                            :alt="
                                schoolProfile?.school_name
                                    ? `Logo ${schoolProfile.school_name}`
                                    : 'Logo sekolah'
                            "
                            class="h-16 w-16 rounded-lg object-contain"
                        />
                        <div>
                            <h2 class="text-xl font-semibold">Sekolah Kami</h2>
                            <p
                                v-if="schoolProfile?.founded_year"
                                class="text-sm text-muted-foreground"
                            >
                                Berdiri sejak tahun
                                {{ schoolProfile.founded_year }}
                            </p>
                        </div>
                    </div>

                    <p
                        class="mt-6 leading-8 whitespace-pre-line text-muted-foreground"
                    >
                        {{
                            schoolProfile?.about ||
                            'Profil sekolah belum tersedia.'
                        }}
                    </p>

                    <div class="mt-8 rounded-xl bg-primary/5 p-5">
                        <p
                            class="text-xs font-semibold tracking-wide text-primary uppercase"
                        >
                            Visi Singkat
                        </p>
                        <p class="mt-2 font-medium">{{ vision }}</p>
                    </div>
                </div>
            </div>

            <aside class="flex flex-col gap-4">
                <div class="rounded-xl border border-border bg-card p-6">
                    <h2 class="text-lg font-semibold">Informasi Kontak</h2>
                    <ul class="mt-4 flex flex-col gap-4 text-sm">
                        <li v-if="schoolProfile?.address" class="flex gap-3">
                            <MapPin
                                class="mt-0.5 size-4 shrink-0 text-primary"
                            />
                            <span class="text-muted-foreground">{{
                                schoolProfile.address
                            }}</span>
                        </li>
                        <li v-if="schoolProfile?.phone" class="flex gap-3">
                            <Phone
                                class="mt-0.5 size-4 shrink-0 text-primary"
                            />
                            <span class="text-muted-foreground">{{
                                schoolProfile.phone
                            }}</span>
                        </li>
                        <li v-if="schoolProfile?.email" class="flex gap-3">
                            <Mail class="mt-0.5 size-4 shrink-0 text-primary" />
                            <span class="text-muted-foreground">{{
                                schoolProfile.email
                            }}</span>
                        </li>
                    </ul>
                    <Link
                        :href="contactIndex.url()"
                        class="mt-6 inline-flex h-9 w-full items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                    >
                        Hubungi Kami
                    </Link>
                </div>

                <div
                    class="overflow-hidden rounded-xl border border-border bg-card"
                >
                    <div
                        class="flex aspect-4/3 flex-col items-center justify-center gap-2 bg-linear-to-br from-primary/10 to-accent text-center"
                    >
                        <MapPin class="size-8 text-primary" />
                        <p class="px-4 text-sm font-medium">Lokasi Sekolah</p>
                        <p class="px-4 text-xs text-muted-foreground">
                            {{
                                schoolProfile?.address ||
                                'Alamat belum tersedia.'
                            }}
                        </p>
                    </div>
                </div>
            </aside>
        </section>
    </div>
</template>
