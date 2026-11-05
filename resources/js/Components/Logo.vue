<script setup>
defineProps({ size: { type: Number, default: 28 } });
</script>

<template>
    <svg class="logo-mark" :width="size" :height="size" viewBox="0 0 28 28" aria-hidden="true">
        <rect width="28" height="28" rx="8" />
        <path d="M4 15h5l2.5-7 4 13 3-9 1.5 3H24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
</template>
