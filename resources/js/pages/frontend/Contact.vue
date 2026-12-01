<script setup lang="ts">
import { computed } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Mail, MapPin, MessageCircle, Phone } from '@lucide/vue';
import { store as contactStore } from '@/actions/App/Http/Controllers/Frontend/ContactController';
import PublicLayout from '@/layouts/PublicLayout.vue';
import { flashToast } from '@/lib/flashToast';
import type { SchoolProfile } from '@/types/gallery';

defineOptions({
    layout: PublicLayout,
});

const page = usePage();

const schoolProfile = computed<SchoolProfile | undefined>(
    () => page.props.schoolProfile as SchoolProfile | undefined,
);

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
});

function submit(): void {
    form.post(contactStore().url, {
        preserveScroll: true,
        onSuccess: () => {
            flashToast('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
            form.reset();
        },
        onError: () => {
            flashToast(
                'error',
                'Pesan gagal dikirim. Silakan periksa kembali isian Anda.',
            );
        },
    });
}
</script>

<template>
    <Head title="Kontak Sekolah" />

    <div class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8">
            <p
                class="text-xs font-semibold tracking-wide text-primary uppercase"
            >
                Hubungi kami
            </p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight">
                Kontak Sekolah
            </h1>
            <p class="mt-2 text-muted-foreground">
                Ada pertanyaan atau informasi yang ingin disampaikan? Kirimkan
                pesan kepada kami.
            </p>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="flex flex-col gap-4">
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
                        <li
                            v-if="schoolProfile?.whatsapp_number"
                            class="flex gap-3"
                        >
                            <MessageCircle
                                class="mt-0.5 size-4 shrink-0 text-primary"
                            />
                            <span class="text-muted-foreground">{{
                                schoolProfile.whatsapp_number
                            }}</span>
                        </li>
                    </ul>
                </div>

                <p
                    class="rounded-xl bg-primary/5 p-5 text-sm text-muted-foreground"
                >
                    Kami akan merespons pesan Anda dalam waktu kerja sekolah.
                </p>
            </div>

            <form
                class="rounded-xl border border-border bg-card p-6 lg:col-span-2"
                @submit.prevent="submit"
            >
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="flex flex-col gap-1.5 text-sm">
                        <span class="font-medium">Nama</span>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            autocomplete="name"
                            class="h-9 rounded-md border border-border bg-background px-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            :class="{ 'border-destructive': form.errors.name }"
                        />
                        <span
                            v-if="form.errors.name"
                            class="text-xs text-destructive"
                            >{{ form.errors.name }}</span
                        >
                    </label>

                    <label class="flex flex-col gap-1.5 text-sm">
                        <span class="font-medium">Email</span>
                        <input
                            v-model="form.email"
                            type="email"
                            required
                            autocomplete="email"
                            class="h-9 rounded-md border border-border bg-background px-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            :class="{ 'border-destructive': form.errors.email }"
                        />
                        <span
                            v-if="form.errors.email"
                            class="text-xs text-destructive"
                            >{{ form.errors.email }}</span
                        >
                    </label>
                </div>

                <label class="mt-4 flex flex-col gap-1.5 text-sm">
                    <span class="font-medium">Subjek</span>
                    <input
                        v-model="form.subject"
                        type="text"
                        required
                        class="h-9 rounded-md border border-border bg-background px-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        :class="{ 'border-destructive': form.errors.subject }"
                    />
                    <span
                        v-if="form.errors.subject"
                        class="text-xs text-destructive"
                        >{{ form.errors.subject }}</span
                    >
                </label>

                <label class="mt-4 flex flex-col gap-1.5 text-sm">
                    <span class="font-medium">Pesan</span>
                    <textarea
                        v-model="form.message"
                        required
                        rows="6"
                        class="rounded-md border border-border bg-background px-3 py-2 text-sm outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        :class="{ 'border-destructive': form.errors.message }"
                    />
                    <span
                        v-if="form.errors.message"
                        class="text-xs text-destructive"
                        >{{ form.errors.message }}</span
                    >
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="mt-6 inline-flex h-10 items-center justify-center rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 disabled:opacity-50"
                >
                    {{ form.processing ? 'Mengirim...' : 'Kirim Pesan' }}
                </button>
            </form>
        </div>
    </div>
</template>
