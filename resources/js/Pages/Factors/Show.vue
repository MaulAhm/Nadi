<script setup>
import { Head, Link } from '@inertiajs/vue3';
import BandTag from '../../Components/BandTag.vue';

defineProps({ factor: Object, items: Array, provisional: Boolean });
</script>

<template>
    <Head :title="factor.name" />
    <div class="page-head">
        <p><Link href="/faktor">Semua faktor</Link></p>
        <h1>{{ factor.name }}</h1>
        <p>{{ factor.desc }}</p>
    </div>

    <div v-if="provisional" class="notice">Hasil sementara, menunggu anggota usaha yang belum mengisi.</div>

    <div class="card">
        <div class="row between">
            <div><span class="stat">{{ factor.percent }}</span> <span class="muted">dari 100 ({{ factor.score }} dari 5)</span></div>
            <BandTag :band="factor.band" />
        </div>
    </div>

    <div class="card table-wrap">
        <table>
            <thead><tr><th>Pertanyaan</th><th>Skor (1 sampai 5)</th><th>Tingkat</th><th>Penjawab</th></tr></thead>
            <tbody>
                <tr v-for="i in items" :key="i.code">
                    <td>{{ i.text }}</td>
                    <td>{{ i.score.toFixed(2) }}</td>
                    <td><BandTag :band="i.level" /></td>
                    <td>{{ i.respondents }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div v-if="factor.recommendation" class="card insight">
        <h3>{{ factor.recommendation.headline }}</h3>
        <p>{{ factor.recommendation.insight }}</p>
        <ul class="actions"><li v-for="a in factor.recommendation.actions" :key="a">{{ a }}</li></ul>
    </div>
</template>
