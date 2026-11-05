<script setup>
import { Head, Link } from '@inertiajs/vue3';
import BandTag from '../../Components/BandTag.vue';
import FactorIcon from '../../Components/FactorIcon.vue';
import ScoreRing from '../../Components/ScoreRing.vue';

defineProps({ hasResult: Boolean, provisional: Boolean, percent: Number, factors: Array });
</script>

<template>
    <Head title="Enam faktor" />
    <div class="page-head">
        <h1>Enam faktor penilaian</h1>
        <p>Pilih satu faktor untuk melihat skor tiap pertanyaannya.</p>
    </div>

    <div v-if="!hasResult" class="card empty">
        <h2>Belum ada hasil</h2>
        <p class="muted">Skor tiap faktor muncul setelah asesmen diisi.</p>
        <Link class="btn" href="/asesmen">Isi asesmen</Link>
    </div>

    <template v-else>
        <div v-if="provisional" class="notice">Hasil sementara, menunggu anggota usaha yang belum mengisi.</div>
        <div class="grid three">
            <Link v-for="f in factors" :key="f.id" :href="`/faktor/${f.id}`" class="card factor-card">
                <div class="top">
                    <ScoreRing :percent="f.percent" :band="f.band" :size="76" />
                    <div>
                        <h3>{{ f.name }}</h3>
                        <BandTag :band="f.band" />
                    </div>
                </div>
                <p class="muted"><FactorIcon :id="f.id" :size="16" style="vertical-align: -3px; margin-right: .35rem" />{{ f.desc }}</p>
            </Link>
        </div>
    </template>
</template>
