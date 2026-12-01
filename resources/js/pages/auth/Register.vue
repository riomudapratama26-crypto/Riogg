<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: {
        title: 'Pendaftaran tidak tersedia',
        description: 'Akses hanya diberikan oleh administrator sekolah.',
    },
});
</script>

<template>
    <Head title="Pendaftaran tidak tersedia" />

    <div class="text-center text-sm text-muted-foreground">
        Pendaftaran akun tidak tersedia. Silakan hubungi administrator sekolah
        untuk mendapatkan akses.
    </div>
</template>
