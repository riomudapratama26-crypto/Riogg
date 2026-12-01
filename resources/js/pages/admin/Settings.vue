<script setup lang="ts">
import { computed, onBeforeUnmount, ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Image as ImageIcon } from '@lucide/vue';
import { update as profileUpdate } from '@/actions/App/Http/Controllers/Admin/SchoolProfileController';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { flashToast } from '@/lib/flashToast';
import { dashboard } from '@/routes';
import { assetUrl } from '@/types/gallery';
import type { SchoolProfile } from '@/types/gallery';

defineOptions({
    layout: [
        AdminLayout,
        {
            breadcrumbs: [
                { title: 'Dashboard', href: dashboard().url },
                { title: 'Pengaturan Sekolah' },
            ],
        },
    ],
});

const props = defineProps<{
    schoolProfile: SchoolProfile;
}>();

const form = useForm({
    school_name: props.schoolProfile.school_name ?? '',
    tagline: props.schoolProfile.tagline ?? '',
    about: props.schoolProfile.about ?? '',
    address: props.schoolProfile.address ?? '',
    phone: props.schoolProfile.phone ?? '',
    email: props.schoolProfile.email ?? '',
    website: props.schoolProfile.website ?? '',
    whatsapp_number: props.schoolProfile.whatsapp_number ?? '',
    facebook_url: props.schoolProfile.facebook_url ?? '',
    instagram_url: props.schoolProfile.instagram_url ?? '',
    youtube_url: props.schoolProfile.youtube_url ?? '',
    founded_year: props.schoolProfile.founded_year ?? '',
    logo: null as File | null,
    hero_image: null as File | null,
});

const logoPreview = ref<string>(assetUrl(props.schoolProfile.logo_path));
const heroPreview = ref<string>(assetUrl(props.schoolProfile.hero_image_path));
const objectUrls = computed(() =>
    [logoPreview.value, heroPreview.value].filter((url) =>
        url.startsWith('blob:'),
    ),
);

function selectFile(field: 'logo' | 'hero_image', event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;

    form[field] = file;

    const target = field === 'logo' ? logoPreview : heroPreview;
    target.value = file
        ? URL.createObjectURL(file)
        : field === 'logo'
          ? assetUrl(props.schoolProfile.logo_path)
          : assetUrl(props.schoolProfile.hero_image_path);
}

function submit(): void {
    form.submit(profileUpdate(), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            flashToast('success', 'Profil sekolah berhasil disimpan.');
            form.logo = null;
            form.hero_image = null;
        },
        onError: () => {
            flashToast(
                'error',
                'Profil sekolah gagal disimpan. Silakan periksa kembali isian Anda.',
            );
        },
    });
}

onBeforeUnmount(() => {
    objectUrls.value.forEach((url) => URL.revokeObjectURL(url));
});
</script>

<template>
    <Head title="Pengaturan Sekolah" />

    <div class="mx-auto flex w-full max-w-4xl flex-col gap-6 p-4 sm:p-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">
                Pengaturan Sekolah
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Kelola identitas dan informasi kontak sekolah yang tampil di
                website.
            </p>
        </div>

        <form class="flex flex-col gap-6" @submit.prevent="submit">
            <section class="rounded-xl border border-border bg-card p-5">
                <h2 class="text-lg font-semibold">Identitas Sekolah</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <label class="flex flex-col gap-1.5 text-sm sm:col-span-2">
                        <span class="font-medium">Nama Sekolah</span>
                        <input
                            v-model="form.school_name"
                            type="text"
                            required
                            class="h-9 rounded-md border border-border bg-background px-3 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            :class="{
                                'border-destructive': form.errors.school_name,
                            }"
                        />
                        <span
                            v-if="form.errors.school_name"
                            class="text-xs text-destructive"
                            >{{ form.errors.school_name }}</span
                        >
                    </label>

                    <label class="flex flex-col gap-1.5 text-sm sm:col-span-2">
                        <span class="font-medium">Tagline</span>
                        <input
                            v-model="form.tagline"
                            type="text"
                            class="h-9 rounded-md border border-border bg-background px-3 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </label>

                    <label class="flex flex-col gap-1.5 text-sm sm:col-span-2">
                        <span class="font-medium">Tentang Sekolah</span>
                        <textarea
                            v-model="form.about"
                            rows="5"
                            class="rounded-md border border-border bg-background px-3 py-2 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </label>

                    <label class="flex flex-col gap-1.5 text-sm">
                        <span class="font-medium">Tahun Berdiri</span>
                        <input
                            v-model="form.founded_year"
                            type="number"
                            min="1900"
                            max="2100"
                            class="h-9 rounded-md border border-border bg-background px-3 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </label>
                </div>
            </section>

            <section class="rounded-xl border border-border bg-card p-5">
                <h2 class="text-lg font-semibold">Kontak</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <label class="flex flex-col gap-1.5 text-sm sm:col-span-2">
                        <span class="font-medium">Alamat</span>
                        <textarea
                            v-model="form.address"
                            rows="3"
                            class="rounded-md border border-border bg-background px-3 py-2 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </label>
                    <label class="flex flex-col gap-1.5 text-sm">
                        <span class="font-medium">Telepon</span>
                        <input
                            v-model="form.phone"
                            type="text"
                            class="h-9 rounded-md border border-border bg-background px-3 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </label>
                    <label class="flex flex-col gap-1.5 text-sm">
                        <span class="font-medium">WhatsApp</span>
                        <input
                            v-model="form.whatsapp_number"
                            type="text"
                            class="h-9 rounded-md border border-border bg-background px-3 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </label>
                    <label class="flex flex-col gap-1.5 text-sm">
                        <span class="font-medium">Email</span>
                        <input
                            v-model="form.email"
                            type="email"
                            class="h-9 rounded-md border border-border bg-background px-3 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </label>
                    <label class="flex flex-col gap-1.5 text-sm">
                        <span class="font-medium">Website</span>
                        <input
                            v-model="form.website"
                            type="text"
                            class="h-9 rounded-md border border-border bg-background px-3 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </label>
                </div>
            </section>

            <section class="rounded-xl border border-border bg-card p-5">
                <h2 class="text-lg font-semibold">Media Sosial</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-3">
                    <label class="flex flex-col gap-1.5 text-sm">
                        <span class="font-medium">Facebook</span>
                        <input
                            v-model="form.facebook_url"
                            type="url"
                            class="h-9 rounded-md border border-border bg-background px-3 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </label>
                    <label class="flex flex-col gap-1.5 text-sm">
                        <span class="font-medium">Instagram</span>
                        <input
                            v-model="form.instagram_url"
                            type="url"
                            class="h-9 rounded-md border border-border bg-background px-3 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </label>
                    <label class="flex flex-col gap-1.5 text-sm">
                        <span class="font-medium">YouTube</span>
                        <input
                            v-model="form.youtube_url"
                            type="url"
                            class="h-9 rounded-md border border-border bg-background px-3 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        />
                    </label>
                </div>
            </section>

            <section class="rounded-xl border border-border bg-card p-5">
                <h2 class="text-lg font-semibold">Gambar</h2>
                <div class="mt-4 grid gap-6 sm:grid-cols-2">
                    <div>
                        <p class="text-sm font-medium">Logo Sekolah</p>
                        <div
                            class="mt-2 flex aspect-4/3 items-center justify-center overflow-hidden rounded-lg border border-border bg-muted"
                        >
                            <img
                                v-if="logoPreview"
                                :src="logoPreview"
                                alt="Pratinjau logo"
                                class="max-h-full max-w-full object-contain"
                            />
                            <ImageIcon
                                v-else
                                class="size-10 text-muted-foreground"
                            />
                        </div>
                        <input
                            type="file"
                            accept="image/*"
                            class="mt-3 w-full text-sm text-muted-foreground"
                            @change="selectFile('logo', $event)"
                        />
                    </div>
                    <div>
                        <p class="text-sm font-medium">Gambar Hero</p>
                        <div
                            class="mt-2 flex aspect-4/3 items-center justify-center overflow-hidden rounded-lg border border-border bg-muted"
                        >
                            <img
                                v-if="heroPreview"
                                :src="heroPreview"
                                alt="Pratinjau hero"
                                class="size-full object-cover"
                            />
                            <ImageIcon
                                v-else
                                class="size-10 text-muted-foreground"
                            />
                        </div>
                        <input
                            type="file"
                            accept="image/*"
                            class="mt-3 w-full text-sm text-muted-foreground"
                            @change="selectFile('hero_image', $event)"
                        />
                    </div>
                </div>
            </section>

            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 disabled:opacity-50"
                >
                    {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                </button>
            </div>
        </form>
    </div>
</template>
