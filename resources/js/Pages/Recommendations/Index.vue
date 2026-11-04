<script setup>
import { Head, Link } from '@inertiajs/vue3';
import BandTag from '../../Components/BandTag.vue';

defineProps({ hasResult: Boolean, provisional: Boolean, percent: Number, status: String, factors: Array });
</script>

<template>
    <Head title="Rekomendasi" />
    <div class="page-head">
        <h1>Rekomendasi</h1>
        <p>Diurutkan dari faktor yang paling lemah. Kerjakan dari atas.</p>
    </div>

    <div v-if="!hasResult" class="card empty">
        <h2>Belum ada hasil</h2>
        <p class="muted">Rekomendasi muncul setelah asesmen diisi.</p>
        <Link class="btn" href="/asesmen">Isi asesmen</Link>
    </div>

    <template v-else>
        <div v-if="provisional" class="notice">Hasil sementara, menunggu anggota usaha yang belum mengisi.</div>
        <div v-for="f in factors" :key="f.id" class="card" :class="{ insight: f.band === 'kurang' }">
            <div class="row between">
                <h2>{{ f.name }}</h2>
                <div class="row"><span class="muted">{{ f.percent }} dari 100</span><BandTag :band="f.band" /></div>
            </div>
            <template v-if="f.recommendation">
                <h3>{{ f.recommendation.headline }}</h3>
                <p>{{ f.recommendation.insight }}</p>
                <ul class="actions"><li v-for="a in f.recommendation.actions" :key="a">{{ a }}</li></ul>
            </template>
        </div>
    </template>
</template>
