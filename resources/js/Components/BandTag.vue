<script setup>
const labels = { kurang: 'Kurang', cukup: 'Cukup', baik: 'Baik', rendah: 'Rendah', sedang: 'Sedang', tinggi: 'Tinggi' };
defineProps({ band: { type: String, default: null } });
</script>

<template>
    <span v-if="band" class="tag" :class="band">{{ labels[band] }}</span>
</template>
