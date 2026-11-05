<script setup>
// Penggaris skor 0-100 dengan tiga zona (Kurang < 50, Cukup 50-74, Baik >= 75).
defineProps({ percent: { type: Number, required: true } });
</script>

<template>
    <div class="ruler" role="img" :aria-label="`Skor ${percent} dari 100`">
        <div class="ruler-pin" :style="{ left: Math.min(100, Math.max(0, percent)) + '%' }">
            <span class="ruler-flag">{{ percent }}</span>
        </div>
        <div class="ruler-track"><i class="z1"></i><i class="z2"></i><i class="z3"></i></div>
        <div class="ruler-scale"><span>Kurang, di bawah 50</span><span>Cukup</span><span>Baik, 75 ke atas</span></div>
    </div>
</template>
