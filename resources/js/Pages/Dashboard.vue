<script setup>
import { Head, Link } from '@inertiajs/vue3';
import Ruler from '../Components/Ruler.vue';
import FactorBars from '../Components/FactorBars.vue';

defineProps({
    scope: String, umkm: String, hasResult: Boolean, provisional: Boolean, progress: Object,
    percent: Number, status: String, factors: Array, weakest: Object,
    stats: Object, ranking: Object, industry: Array, age: Array,
});

const statusLabel = { baik: 'Kondisi baik', cukup: 'Kondisi cukup', kurang: 'Kondisi kurang' };
const maxOf = (rows) => Math.max(1, ...rows.map((r) => r.count));
</script>

<template>
    <Head title="Ringkasan" />

    <div class="page-head">
        <h1>{{ scope === 'global' ? 'Ringkasan seluruh usaha' : (umkm ?? 'Ringkasan') }}</h1>
        <p v-if="scope === 'global'">Rata-rata dari semua asesmen yang sudah selesai.</p>
        <p v-else-if="umkm">Skor kesehatan usaha berdasarkan jawaban pemilik dan karyawan.</p>
    </div>

    <div v-if="scope === 'umkm' && !umkm" class="card empty">
        <h2>Usaha Anda belum terdaftar</h2>
        <p class="muted">Daftarkan usaha dulu agar Anda bisa mengisi asesmen.</p>
        <Link class="btn" href="/usaha/baru">Daftarkan usaha</Link>
    </div>

    <div v-else-if="!hasResult" class="card empty">
        <h2>Belum ada hasil</h2>
        <p v-if="scope === 'global'" class="muted">Hasil muncul setelah ada usaha yang menyelesaikan asesmen.</p>
        <template v-else>
            <p class="muted">
                Skor muncul begitu ada yang mengisi asesmen.
                <template v-if="progress">Sudah mengisi: {{ progress.responded }} dari {{ progress.members }} anggota.</template>
            </p>
            <Link class="btn" href="/asesmen">Isi asesmen</Link>
        </template>
    </div>

    <template v-else>
        <div v-if="provisional" class="notice">
            Hasil sementara. Belum semua anggota usaha mengisi asesmen
            <template v-if="progress">({{ progress.responded }} dari {{ progress.members }} sudah)</template>.
        </div>

        <section class="card hero" aria-labelledby="skor">
            <h2 id="skor" class="muted">Skor kesehatan usaha</h2>
            <div class="hero-score">
                <span class="hero-num">{{ percent }}</span>
                <span class="hero-of">dari 100</span>
                <span class="hero-status" :class="status">{{ statusLabel[status] }}</span>
            </div>
            <Ruler :percent="percent" />
        </section>

        <section v-if="weakest && weakest.recommendation" class="card insight">
            <h3>Perlu perhatian lebih dulu: {{ weakest.name }}</h3>
            <p><strong>{{ weakest.recommendation.headline }}.</strong> {{ weakest.recommendation.insight }}</p>
            <Link v-if="scope === 'umkm'" href="/rekomendasi">Lihat semua langkah</Link>
        </section>

        <section class="card">
            <div class="row between">
                <h2>Enam faktor</h2>
                <a v-if="scope === 'umkm'" class="btn ghost" href="/laporan.pdf">Unduh laporan PDF</a>
            </div>
            <FactorBars :factors="factors" :linked="scope === 'umkm'" />
        </section>
    </template>

    <div class="grid three" style="margin-top: 1rem">
        <div class="card"><div class="stat">{{ stats.umkm }}</div><div class="muted">Usaha terdaftar</div></div>
        <div class="card"><div class="stat">{{ stats.respondents }}</div><div class="muted">Responden</div></div>
        <div class="card"><div class="stat">{{ stats.factors }}</div><div class="muted">Faktor dianalisis</div></div>
    </div>

    <div class="grid two" style="margin-top: 1rem">
        <div class="card">
            <h3>Usaha terdaftar menurut industri</h3>
            <div class="bars">
                <div v-for="r in industry" :key="r.label" class="bar-row">
                    <span class="name">{{ r.label }}</span>
                    <div class="bar-track"><span class="bar-fill" :style="{ width: (r.count / maxOf(industry)) * 100 + '%' }"></span></div>
                    <div class="bar-num">{{ r.count }}</div>
                </div>
            </div>
        </div>
        <div class="card">
            <h3>Usaha terdaftar menurut usia</h3>
            <div class="bars">
                <div v-for="r in age" :key="r.label" class="bar-row">
                    <span class="name">{{ r.label }}</span>
                    <div class="bar-track"><span class="bar-fill" :style="{ width: (r.count / maxOf(age)) * 100 + '%' }"></span></div>
                    <div class="bar-num">{{ r.count }}</div>
                </div>
            </div>
        </div>
    </div>

    <div v-if="ranking && (ranking.top.length || ranking.bottom.length)" class="grid two" style="margin-top: 1rem">
        <div class="card">
            <h3>Skor tertinggi</h3>
            <ul class="rank"><li v-for="r in ranking.top" :key="r.name"><span>{{ r.name }}</span><strong>{{ r.percent }}</strong></li></ul>
        </div>
        <div class="card">
            <h3>Skor terendah</h3>
            <ul class="rank"><li v-for="r in ranking.bottom" :key="r.name"><span>{{ r.name }}</span><strong>{{ r.percent }}</strong></li></ul>
        </div>
    </div>
</template>
