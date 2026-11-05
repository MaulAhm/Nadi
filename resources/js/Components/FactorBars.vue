<script setup>
import { Link } from '@inertiajs/vue3';
import FactorIcon from './FactorIcon.vue';

defineProps({ factors: { type: Array, required: true }, linked: { type: Boolean, default: true } });
</script>

<template>
    <div class="bars">
        <div v-for="f in factors" :key="f.id" class="bar-row">
            <span class="bar-label">
                <FactorIcon :id="f.id" :size="18" />
                <Link v-if="linked" :href="`/faktor/${f.id}`">{{ f.name }}</Link>
                <span v-else class="name">{{ f.name }}</span>
            </span>
            <div class="bar-track"><span class="bar-fill" :class="f.band" :style="{ width: f.percent + '%' }"></span></div>
            <div class="bar-num">{{ f.percent }}</div>
        </div>
    </div>
</template>
