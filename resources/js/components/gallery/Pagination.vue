<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Paginated } from '@/types/gallery';

const props = defineProps<{
    links: Paginated<unknown>['links'];
}>();

function displayLabel(label: string): string {
    return label
        .replace(/&laquo;/gi, '«')
        .replace(/&raquo;/gi, '»')
        .replace(/&hellip;/gi, '…')
        .replace(/<[^>]*>/g, '')
        .trim();
}
</script>

<template>
    <nav
        v-if="props.links.length > 2"
        class="flex flex-wrap items-center justify-center gap-1"
        aria-label="Paginasi"
    >
        <template
            v-for="(link, index) in props.links"
            :key="`${link.label}-${index}`"
        >
            <span
                v-if="!link.url"
                class="inline-flex h-9 min-w-9 items-center justify-center rounded-md border border-border px-3 text-sm text-muted-foreground opacity-50"
                aria-disabled="true"
            >
                {{ displayLabel(link.label) }}
            </span>
            <Link
                v-else
                :href="link.url"
                class="inline-flex h-9 min-w-9 items-center justify-center rounded-md border px-3 text-sm transition-colors"
                :class="
                    link.active
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'border-border bg-background text-foreground hover:bg-accent'
                "
                :aria-current="link.active ? 'page' : undefined"
                :preserve-scroll="true"
            >
                {{ displayLabel(link.label) }}
            </Link>
        </template>
    </nav>
</template>
