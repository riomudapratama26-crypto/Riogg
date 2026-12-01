<script setup lang="ts">
import { computed } from 'vue';
import { ChevronLeft, ChevronRight, X } from '@lucide/vue';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { assetUrl } from '@/types/gallery';
import type { Photo } from '@/types/gallery';

const props = defineProps<{
    photos: Photo[];
    openIndex: number | null;
}>();

const emit = defineEmits<{
    close: [];
    'update:openIndex': [index: number | null];
}>();

const isOpen = computed(
    () => props.openIndex !== null && props.photos.length > 0,
);

const currentPhoto = computed<Photo | null>(() => {
    if (props.openIndex === null) {
        return null;
    }

    return props.photos[props.openIndex] ?? null;
});

const currentImage = computed(() => {
    return currentPhoto.value ? assetUrl(currentPhoto.value.file_path) : '';
});

function handleOpenChange(value: boolean): void {
    if (!value) {
        emit('close');
    }
}

function move(offset: number): void {
    if (props.openIndex === null || props.photos.length === 0) {
        return;
    }

    const nextIndex =
        (props.openIndex + offset + props.photos.length) % props.photos.length;
    emit('update:openIndex', nextIndex);
}
</script>

<template>
    <Dialog :open="isOpen" @update:open="handleOpenChange">
        <DialogContent
            class="max-w-5xl gap-3 p-3 sm:p-5"
            @keydown.left.prevent="move(-1)"
            @keydown.right.prevent="move(1)"
        >
            <DialogHeader v-if="currentPhoto" class="sr-only">
                <DialogTitle>{{
                    currentPhoto.title || 'Foto galeri'
                }}</DialogTitle>
                <DialogDescription>{{
                    currentPhoto.caption || 'Lihat foto dalam galeri sekolah.'
                }}</DialogDescription>
            </DialogHeader>

            <div
                v-if="currentPhoto"
                class="relative flex items-center justify-center overflow-hidden rounded-lg bg-muted"
            >
                <img
                    :src="currentImage"
                    :alt="currentPhoto.title || 'Foto galeri'"
                    class="max-h-[65vh] w-full object-contain"
                />

                <button
                    v-if="props.photos.length > 1"
                    type="button"
                    class="absolute left-2 inline-flex size-10 items-center justify-center rounded-full bg-black/50 text-white transition-colors hover:bg-black/70"
                    aria-label="Foto sebelumnya"
                    @click="move(-1)"
                >
                    <ChevronLeft class="size-6" />
                </button>
                <button
                    v-if="props.photos.length > 1"
                    type="button"
                    class="absolute right-2 inline-flex size-10 items-center justify-center rounded-full bg-black/50 text-white transition-colors hover:bg-black/70"
                    aria-label="Foto berikutnya"
                    @click="move(1)"
                >
                    <ChevronRight class="size-6" />
                </button>
                <button
                    type="button"
                    class="absolute top-2 right-2 inline-flex size-9 items-center justify-center rounded-full bg-black/50 text-white transition-colors hover:bg-black/70"
                    aria-label="Tutup"
                    @click="emit('close')"
                >
                    <X class="size-5" />
                </button>
            </div>

            <DialogFooter
                v-if="currentPhoto"
                class="flex-col items-start gap-1 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <p class="font-semibold">
                        {{ currentPhoto.title || 'Tanpa judul' }}
                    </p>
                    <p
                        v-if="currentPhoto.caption"
                        class="text-sm text-muted-foreground"
                    >
                        {{ currentPhoto.caption }}
                    </p>
                </div>
                <p class="text-xs text-muted-foreground">
                    {{ (props.openIndex ?? 0) + 1 }} / {{ props.photos.length }}
                </p>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
