<script setup>
// Ikon per faktor: 1 Nilai Organisasi, 2 Keterlibatan Pemimpin, 3 Sumber Daya Institusi,
// 4 Stabilitas Operasional, 5 Kualitas Tempat Kerja, 6 Kinerja Ekonomi
defineProps({ id: { type: Number, required: true }, size: { type: Number, default: 20 } });
</script>

<template>
    <svg class="ficon" :width="size" :height="size" viewBox="0 0 24 24" aria-hidden="true">
        <template v-if="id === 1"><circle cx="9" cy="8" r="3.2" /><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6" /><circle cx="17" cy="9" r="2.5" /><path d="M17 14c2.5 0 4.5 2 4.5 4.5" /></template>
        <template v-else-if="id === 2"><path d="M5 21V4" /><path d="M5 4h11l-2 4 2 4H5" /></template>
        <template v-else-if="id === 3"><path d="M3 10l9-6 9 6" /><path d="M5 10v8M10 10v8M14 10v8M19 10v8" /><path d="M3 20h18" /></template>
        <template v-else-if="id === 4"><path d="M12 3l8 3v6c0 4.5-3.2 7.8-8 9-4.8-1.2-8-4.5-8-9V6z" /><path d="M9 12l2 2 4-4" /></template>
        <template v-else-if="id === 5"><rect x="3" y="7" width="18" height="13" rx="2" /><path d="M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2" /><path d="M3 13h18" /></template>
        <template v-else><path d="M3 17l6-6 4 4 8-9" /><path d="M15 6h6v6" /></template>
    </svg>
</template>
