<script setup>
import { computed } from 'vue';

const props = defineProps({
    percent: { type: Number, required: true },
    band: { type: String, default: null },
    size: { type: Number, default: 84 },
});

const r = 34;
const circumference = 2 * Math.PI * r;
const dash = computed(() => `${(circumference * Math.min(100, Math.max(0, props.percent))) / 100} ${circumference}`);
</script>

<template>
    <div class="ring" :style="{ width: size + 'px', height: size + 'px' }" role="img" :aria-label="`Skor ${percent} dari 100`">
        <svg :width="size" :height="size" viewBox="0 0 84 84">
            <circle class="ring-bg" cx="42" cy="42" :r="r" stroke-width="8" />
            <circle class="ring-fg" :class="band" cx="42" cy="42" :r="r" stroke-width="8" :stroke-dasharray="dash" />
        </svg>
        <span class="ring-num">{{ percent }}</span>
    </div>
</template>
