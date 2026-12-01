<script setup lang="ts">
import { computed, reactive, ref, watch } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Search, Trash2 } from '@lucide/vue';
import * as albumActions from '@/actions/App/Http/Controllers/Admin/AlbumController';
import * as categoryActions from '@/actions/App/Http/Controllers/Admin/CategoryController';
import * as photoActions from '@/actions/App/Http/Controllers/Admin/PhotoController';
import * as postActions from '@/actions/App/Http/Controllers/Admin/PostController';
import * as userActions from '@/actions/App/Http/Controllers/Admin/UserController';
import * as videoActions from '@/actions/App/Http/Controllers/Admin/VideoController';
import Pagination from '@/components/gallery/Pagination.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { flashToast } from '@/lib/flashToast';
import { dashboard } from '@/routes';
import { assetUrl } from '@/types/gallery';
import type { Album, Category, Filters, Paginated } from '@/types/gallery';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

defineOptions({
    layout: [
        AdminLayout,
        {
            breadcrumbs: [
                { title: 'Dashboard', href: dashboard().url },
                { title: 'Kelola Data' },
            ],
        },
    ],
});

type Resource =
    | 'categories'
    | 'albums'
    | 'photos'
    | 'videos'
    | 'posts'
    | 'users';
type Row = Record<string, unknown>;
type FieldType =
    | 'text'
    | 'textarea'
    | 'number'
    | 'date'
    | 'datetime-local'
    | 'select'
    | 'checkbox'
    | 'file'
    | 'files'
    | 'password';

type Field = {
    key: string;
    label: string;
    type: FieldType;
    options?: { value: string | number; label: string }[];
};

type Column = {
    key: string;
    label: string;
    type?: 'text' | 'boolean' | 'image' | 'relation' | 'date';
};

const props = withDefaults(
    defineProps<{
        resource: Resource;
        rows: Paginated<Row>;
        filters: Filters;
        options: {
            categories?: Category[];
            albums?: Album[];
            roles?: string[];
        };
        can: {
            manageUsers: boolean;
        };
    }>(),
    {
        options: () => ({}),
        can: () => ({ manageUsers: false }),
    },
);

const adapters = {
    categories: {
        indexUrl: () => categoryActions.index.url(),
        store: () => categoryActions.store(),
        update: (id: number) => categoryActions.update(id),
        destroyUrl: (id: number) => categoryActions.destroy.url(id),
    },
    albums: {
        indexUrl: () => albumActions.index.url(),
        store: () => albumActions.store(),
        update: (id: number) => albumActions.update(id),
        destroyUrl: (id: number) => albumActions.destroy.url(id),
    },
    photos: {
        indexUrl: () => photoActions.index.url(),
        store: () => photoActions.store(),
        update: (id: number) => photoActions.update(id),
        destroyUrl: (id: number) => photoActions.destroy.url(id),
    },
    videos: {
        indexUrl: () => videoActions.index.url(),
        store: () => videoActions.store(),
        update: (id: number) => videoActions.update(id),
        destroyUrl: (id: number) => videoActions.destroy.url(id),
    },
    posts: {
        indexUrl: () => postActions.index.url(),
        store: () => postActions.store(),
        update: (id: number) => postActions.update(id),
        destroyUrl: (id: number) => postActions.destroy.url(id),
    },
    users: {
        indexUrl: () => userActions.index.url(),
        store: () => userActions.store(),
        update: (id: number) => userActions.update(id),
        destroyUrl: (id: number) => userActions.destroy.url(id),
    },
};

const resourceLabels: Record<Resource, string> = {
    categories: 'Kategori',
    albums: 'Album',
    photos: 'Foto',
    videos: 'Video',
    posts: 'Berita',
    users: 'Pengguna',
};

const resourceOrder: Resource[] = [
    'categories',
    'albums',
    'photos',
    'videos',
    'posts',
    'users',
];

const dialogOpen = ref(false);
const editingId = ref<number | null>(null);
const searchTerm = ref(props.filters.search ?? '');

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: '',
    slug: '',
    description: '',
    is_active: false,
    is_featured: false,
    is_published: true,
    category_id: '',
    album_id: '',
    title: '',
    caption: '',
    taken_at: '',
    sort_order: 0,
    event_date: '',
    published_at: '',
    excerpt: '',
    body: '',
    source_type: 'youtube',
    video_url: '',
    file: null as File | null,
    files: [] as File[],
});

const adapter = computed(() => adapters[props.resource]);

const canView = computed(
    () => props.resource !== 'users' || props.can.manageUsers,
);

const tabs = computed(() => {
    return resourceOrder
        .filter((resource) => resource !== 'users' || props.can.manageUsers)
        .map((resource) => ({
            resource,
            label: resourceLabels[resource],
            href: adapters[resource].indexUrl(),
        }));
});

const categoryOptions = computed(() => {
    return (props.options.categories ?? []).map((category) => ({
        value: category.id,
        label: category.name,
    }));
});

const albumOptions = computed(() => {
    return (props.options.albums ?? []).map((album) => ({
        value: album.id,
        label: album.title,
    }));
});

const fields = computed<Field[]>(() => {
    switch (props.resource) {
        case 'categories':
            return [
                { key: 'name', label: 'Nama', type: 'text' },
                { key: 'slug', label: 'Slug', type: 'text' },
                { key: 'description', label: 'Deskripsi', type: 'textarea' },
                { key: 'is_active', label: 'Aktif', type: 'checkbox' },
            ];
        case 'albums':
            return [
                {
                    key: 'category_id',
                    label: 'Kategori',
                    type: 'select',
                    options: categoryOptions.value,
                },
                { key: 'title', label: 'Judul', type: 'text' },
                { key: 'slug', label: 'Slug', type: 'text' },
                { key: 'description', label: 'Deskripsi', type: 'textarea' },
                { key: 'event_date', label: 'Tanggal Kegiatan', type: 'date' },
                { key: 'is_featured', label: 'Unggulan', type: 'checkbox' },
                {
                    key: 'is_published',
                    label: 'Dipublikasikan',
                    type: 'checkbox',
                },
            ];
        case 'photos':
            return [
                {
                    key: 'album_id',
                    label: 'Album',
                    type: 'select',
                    options: albumOptions.value,
                },
                { key: 'title', label: 'Judul', type: 'text' },
                { key: 'caption', label: 'Keterangan', type: 'textarea' },
                { key: 'taken_at', label: 'Tanggal Diambil', type: 'date' },
                { key: 'sort_order', label: 'Urutan', type: 'number' },
                { key: 'is_featured', label: 'Unggulan', type: 'checkbox' },
                { key: 'file', label: 'File Foto', type: 'file' },
                { key: 'files', label: 'Beberapa Foto', type: 'files' },
            ];
        case 'videos':
            return [
                { key: 'title', label: 'Judul', type: 'text' },
                { key: 'slug', label: 'Slug', type: 'text' },
                { key: 'description', label: 'Deskripsi', type: 'textarea' },
                {
                    key: 'source_type',
                    label: 'Sumber',
                    type: 'select',
                    options: [
                        { value: 'youtube', label: 'YouTube' },
                        { value: 'upload', label: 'Upload File' },
                    ],
                },
                { key: 'video_url', label: 'URL Video', type: 'text' },
                { key: 'event_date', label: 'Tanggal Kegiatan', type: 'date' },
                {
                    key: 'is_published',
                    label: 'Dipublikasikan',
                    type: 'checkbox',
                },
                { key: 'file', label: 'File Video', type: 'file' },
            ];
        case 'posts':
            return [
                { key: 'title', label: 'Judul', type: 'text' },
                { key: 'slug', label: 'Slug', type: 'text' },
                { key: 'excerpt', label: 'Ringkasan', type: 'textarea' },
                { key: 'body', label: 'Isi Berita', type: 'textarea' },
                {
                    key: 'published_at',
                    label: 'Waktu Terbit',
                    type: 'datetime-local',
                },
                {
                    key: 'is_published',
                    label: 'Dipublikasikan',
                    type: 'checkbox',
                },
            ];
        case 'users':
            return [
                { key: 'name', label: 'Nama', type: 'text' },
                { key: 'email', label: 'Email', type: 'text' },
                {
                    key: 'role',
                    label: 'Peran',
                    type: 'select',
                    options: (
                        props.options.roles ?? ['admin', 'editor', 'siswa']
                    ).map((role) => ({
                        value: role,
                        label: role,
                    })),
                },
                { key: 'password', label: 'Password', type: 'password' },
            ];
    }
});

const columns = computed<Column[]>(() => {
    switch (props.resource) {
        case 'categories':
            return [
                { key: 'name', label: 'Nama' },
                { key: 'slug', label: 'Slug' },
                { key: 'is_active', label: 'Status', type: 'boolean' },
            ];
        case 'albums':
            return [
                { key: 'cover_photo_path', label: 'Cover', type: 'image' },
                { key: 'title', label: 'Judul' },
                { key: 'category_id', label: 'Kategori', type: 'relation' },
                { key: 'event_date', label: 'Tanggal', type: 'date' },
                { key: 'is_published', label: 'Status', type: 'boolean' },
            ];
        case 'photos':
            return [
                { key: 'file_path', label: 'Foto', type: 'image' },
                { key: 'title', label: 'Judul' },
                { key: 'album_id', label: 'Album', type: 'relation' },
                { key: 'taken_at', label: 'Tanggal', type: 'date' },
                { key: 'views_count', label: 'Dilihat' },
            ];
        case 'videos':
            return [
                { key: 'title', label: 'Judul' },
                { key: 'source_type', label: 'Sumber' },
                { key: 'event_date', label: 'Tanggal', type: 'date' },
                { key: 'is_published', label: 'Status', type: 'boolean' },
            ];
        case 'posts':
            return [
                { key: 'title', label: 'Judul' },
                { key: 'slug', label: 'Slug' },
                { key: 'published_at', label: 'Diterbitkan', type: 'date' },
                { key: 'is_published', label: 'Status', type: 'boolean' },
            ];
        case 'users':
            return [
                { key: 'name', label: 'Nama' },
                { key: 'email', label: 'Email' },
                { key: 'role', label: 'Peran' },
            ];
    }
});

watch(
    () => props.filters,
    (filters) => {
        searchTerm.value = filters.search ?? '';
    },
);

watch(
    () => props.resource,
    () => {
        dialogOpen.value = false;
    },
);

function getFormValue(key: string): unknown {
    return (form as unknown as Record<string, unknown>)[key];
}

function setFormValue(key: string, value: unknown): void {
    (form as unknown as Record<string, unknown>)[key] = value;
}

function valueForInput(field: Field, value: unknown): string {
    if (value === null || value === undefined) {
        return '';
    }

    const text = String(value);

    if (field.type === 'date') {
        return text.slice(0, 10);
    }

    if (field.type === 'datetime-local') {
        return text.slice(0, 16).replace(' ', 'T');
    }

    return text;
}

function openCreate(): void {
    editingId.value = null;
    form.clearErrors();

    fields.value.forEach((field) => {
        if (field.type === 'checkbox') {
            setFormValue(field.key, field.key === 'is_published');
        } else if (field.type === 'file') {
            setFormValue(field.key, null);
        } else if (field.type === 'files') {
            setFormValue(field.key, []);
        } else {
            setFormValue(field.key, field.key === 'sort_order' ? 0 : '');
        }
    });

    dialogOpen.value = true;
}

function openEdit(row: Row): void {
    editingId.value = Number(row.id);
    form.clearErrors();

    fields.value.forEach((field) => {
        if (
            field.type === 'file' ||
            field.type === 'files' ||
            field.type === 'password'
        ) {
            setFormValue(field.key, field.type === 'files' ? [] : null);
            return;
        }

        if (field.type === 'checkbox') {
            setFormValue(field.key, Boolean(row[field.key]));
            return;
        }

        setFormValue(field.key, valueForInput(field, row[field.key]));
    });

    dialogOpen.value = true;
}

function setFile(field: Field, event: Event): void {
    const input = event.target as HTMLInputElement;

    setFormValue(
        field.key,
        field.type === 'files'
            ? Array.from(input.files ?? [])
            : (input.files?.[0] ?? null),
    );
}

function setCheckbox(field: Field, event: Event): void {
    setFormValue(field.key, (event.target as HTMLInputElement).checked);
}

function setFromEvent(field: Field, event: Event): void {
    const target = event.target as
        | HTMLInputElement
        | HTMLSelectElement
        | HTMLTextAreaElement;

    setFormValue(field.key, target.value);
}

function errorFor(field: Field): string | undefined {
    const errors = form.errors as unknown as Record<string, string | undefined>;

    return errors[field.key];
}

function getStringValue(key: string): string {
    const value = getFormValue(key);

    return value === null || value === undefined ? '' : String(value);
}

function payload(): Record<string, unknown> {
    return Object.fromEntries(
        fields.value.map((field) => [field.key, getFormValue(field.key)]),
    );
}

function submit(): void {
    const options = {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            dialogOpen.value = false;
            flashToast(
                'success',
                editingId.value
                    ? 'Data berhasil diperbarui.'
                    : 'Data berhasil ditambahkan.',
            );
        },
        onError: () => {
            flashToast(
                'error',
                'Data gagal disimpan. Silakan periksa kembali isian Anda.',
            );
        },
    };

    form.transform(() => payload());

    if (editingId.value === null) {
        form.post(adapter.value.store().url, options);
        return;
    }

    form.submit(adapter.value.update(editingId.value), options);
}

function destroy(row: Row): void {
    const id = Number(row.id);

    if (!window.confirm(`Hapus ${resourceLabels[props.resource]} ini?`)) {
        return;
    }

    router.delete(adapter.value.destroyUrl(id), {
        preserveScroll: true,
        onSuccess: () => flashToast('success', 'Data berhasil dihapus.'),
        onError: () => flashToast('error', 'Data gagal dihapus.'),
    });
}

function search(): void {
    router.get(
        adapter.value.indexUrl(),
        { search: searchTerm.value },
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
}

function displayValue(row: Row, column: Column): string {
    const value = row[column.key];

    if (value === null || value === undefined || value === '') {
        return '-';
    }

    if (column.type === 'boolean') {
        return value ? 'Ya' : 'Tidak';
    }

    if (column.type === 'relation') {
        if (column.key === 'category_id') {
            return (
                (props.options.categories ?? []).find(
                    (category) => category.id === Number(value),
                )?.name ?? '-'
            );
        }

        if (column.key === 'album_id') {
            return (
                (props.options.albums ?? []).find(
                    (album) => album.id === Number(value),
                )?.title ?? '-'
            );
        }
    }

    return String(value);
}
</script>

<template>
    <Head :title="`Kelola ${resourceLabels[props.resource]}`" />

    <div class="flex flex-col gap-5 p-4 sm:p-6">
        <div
            class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight">
                    Kelola {{ resourceLabels[props.resource] }}
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Tambah, ubah, dan hapus data
                    {{ resourceLabels[props.resource].toLowerCase() }}.
                </p>
            </div>
            <button
                v-if="canView"
                type="button"
                class="inline-flex h-9 items-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
                @click="openCreate"
            >
                <Plus class="size-4" />
                Tambah {{ resourceLabels[props.resource] }}
            </button>
        </div>

        <div class="flex flex-wrap gap-2">
            <Link
                v-for="tab in tabs"
                :key="tab.resource"
                :href="tab.href"
                class="rounded-md border px-3 py-1.5 text-sm font-medium transition-colors"
                :class="
                    tab.resource === props.resource
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'border-border bg-background hover:bg-accent'
                "
                :preserve-scroll="true"
            >
                {{ tab.label }}
            </Link>
        </div>

        <div
            v-if="!canView"
            class="rounded-xl border border-dashed border-border bg-card p-10 text-center text-sm text-muted-foreground"
        >
            Anda tidak memiliki akses untuk mengelola pengguna.
        </div>

        <template v-else>
            <form class="flex flex-wrap gap-2" @submit.prevent="search">
                <div class="relative min-w-56 flex-1">
                    <Search
                        class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <input
                        v-model="searchTerm"
                        type="search"
                        placeholder="Cari data..."
                        class="h-9 w-full rounded-md border border-border bg-background pr-3 pl-9 text-sm outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    />
                </div>
                <button
                    type="submit"
                    class="inline-flex h-9 items-center rounded-md border border-border px-4 text-sm font-medium transition-colors hover:bg-accent"
                >
                    Cari
                </button>
            </form>

            <p class="text-sm text-muted-foreground">
                Menampilkan {{ props.rows.from ?? 0 }}–{{
                    props.rows.to ?? 0
                }}
                dari {{ props.rows.total }} data
            </p>

            <div
                class="overflow-hidden rounded-xl border border-border bg-card"
            >
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead
                            class="bg-muted/50 text-xs text-muted-foreground uppercase"
                        >
                            <tr>
                                <th
                                    v-for="column in columns"
                                    :key="column.key"
                                    class="px-4 py-3 font-medium"
                                >
                                    {{ column.label }}
                                </th>
                                <th class="px-4 py-3 text-right font-medium">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            <tr
                                v-for="row in props.rows.data"
                                :key="String(row.id)"
                            >
                                <td
                                    v-for="column in columns"
                                    :key="column.key"
                                    class="px-4 py-3"
                                >
                                    <img
                                        v-if="column.type === 'image'"
                                        :src="
                                            assetUrl(
                                                String(row[column.key] ?? ''),
                                            )
                                        "
                                        :alt="
                                            String(row.title ?? row.name ?? '')
                                        "
                                        class="h-10 w-14 rounded-md object-cover"
                                    />
                                    <span
                                        v-else-if="column.type === 'boolean'"
                                        class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium"
                                        :class="
                                            row[column.key]
                                                ? 'bg-green-500/15 text-green-700 dark:text-green-300'
                                                : 'bg-muted text-muted-foreground'
                                        "
                                    >
                                        {{ displayValue(row, column) }}
                                    </span>
                                    <span
                                        v-else
                                        class="line-clamp-2 max-w-xs"
                                        >{{ displayValue(row, column) }}</span
                                    >
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-1">
                                        <button
                                            type="button"
                                            class="inline-flex size-8 items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
                                            :aria-label="`Ubah ${resourceLabels[props.resource]}`"
                                            @click="openEdit(row)"
                                        >
                                            <Pencil class="size-4" />
                                        </button>
                                        <button
                                            type="button"
                                            class="inline-flex size-8 items-center justify-center rounded-md text-destructive transition-colors hover:bg-destructive/10"
                                            :aria-label="`Hapus ${resourceLabels[props.resource]}`"
                                            @click="destroy(row)"
                                        >
                                            <Trash2 class="size-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!props.rows.data.length">
                                <td
                                    :colspan="columns.length + 1"
                                    class="px-4 py-10 text-center text-muted-foreground"
                                >
                                    Belum ada data.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <Pagination :links="props.rows.links" />

            <Dialog v-model:open="dialogOpen">
                <DialogContent class="max-h-[90vh] max-w-2xl overflow-y-auto">
                    <DialogHeader>
                        <DialogTitle>
                            {{ editingId ? 'Ubah' : 'Tambah' }}
                            {{ resourceLabels[props.resource] }}
                        </DialogTitle>
                        <DialogDescription>
                            Isi data berikut lalu simpan perubahan.
                        </DialogDescription>
                    </DialogHeader>

                    <form
                        class="grid gap-4 sm:grid-cols-2"
                        @submit.prevent="submit"
                    >
                        <label
                            v-for="field in fields"
                            :key="field.key"
                            class="flex flex-col gap-1.5 text-sm"
                            :class="{
                                'sm:col-span-2': [
                                    'textarea',
                                    'file',
                                    'files',
                                ].includes(field.type),
                            }"
                        >
                            <template v-if="field.type === 'checkbox'">
                                <span class="flex items-center gap-2">
                                    <input
                                        type="checkbox"
                                        class="size-4 rounded border-border"
                                        :checked="
                                            Boolean(getFormValue(field.key))
                                        "
                                        @change="setCheckbox(field, $event)"
                                    />
                                    <span class="font-medium">{{
                                        field.label
                                    }}</span>
                                </span>
                            </template>
                            <template v-else>
                                <span class="font-medium">{{
                                    field.label
                                }}</span>

                                <select
                                    v-if="field.type === 'select'"
                                    class="h-9 rounded-md border border-border bg-background px-3 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                    :value="getStringValue(field.key)"
                                    @change="setFromEvent(field, $event)"
                                >
                                    <option value="">
                                        Pilih {{ field.label.toLowerCase() }}
                                    </option>
                                    <option
                                        v-for="option in field.options"
                                        :key="option.value"
                                        :value="option.value"
                                    >
                                        {{ option.label }}
                                    </option>
                                </select>

                                <textarea
                                    v-else-if="field.type === 'textarea'"
                                    rows="4"
                                    class="rounded-md border border-border bg-background px-3 py-2 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                    :value="getStringValue(field.key)"
                                    @input="setFromEvent(field, $event)"
                                />

                                <input
                                    v-else-if="
                                        field.type === 'file' ||
                                        field.type === 'files'
                                    "
                                    type="file"
                                    :accept="
                                        props.resource === 'videos'
                                            ? 'video/*'
                                            : 'image/*'
                                    "
                                    :multiple="field.type === 'files'"
                                    class="text-sm text-muted-foreground"
                                    @change="setFile(field, $event)"
                                />

                                <input
                                    v-else
                                    :type="
                                        field.type === 'password'
                                            ? 'password'
                                            : field.type === 'number'
                                              ? 'number'
                                              : field.type === 'date'
                                                ? 'date'
                                                : field.type ===
                                                    'datetime-local'
                                                  ? 'datetime-local'
                                                  : 'text'
                                    "
                                    class="h-9 rounded-md border border-border bg-background px-3 outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                    :value="getStringValue(field.key)"
                                    @input="setFromEvent(field, $event)"
                                />
                            </template>

                            <span
                                v-if="errorFor(field)"
                                class="text-xs text-destructive"
                            >
                                {{ errorFor(field) }}
                            </span>
                        </label>

                        <DialogFooter class="sm:col-span-2">
                            <button
                                type="button"
                                class="inline-flex h-9 items-center rounded-md border border-border px-4 text-sm font-medium transition-colors hover:bg-accent"
                                @click="dialogOpen = false"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex h-9 items-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 disabled:opacity-50"
                            >
                                {{
                                    form.processing ? 'Menyimpan...' : 'Simpan'
                                }}
                            </button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>
        </template>
    </div>
</template>
