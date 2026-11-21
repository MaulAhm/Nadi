<script setup>
import { computed, reactive, ref } from 'vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({ factors: Array, defaultId: String, configured: Boolean });

const form = reactive({ id_umkm: props.defaultId, ...Object.fromEntries(props.factors.map((f) => [f.key, null])) });
const loading = ref(false);
const errors = ref([]);
const result = ref(null);

const ready = computed(() => /^UMKM\d{3}$/.test(form.id_umkm) && props.factors.every((f) => form[f.key] !== null));
// n8n versi modul hanya mengirim id_umkm, total_skor, status, label. Warna, rekomendasi, dan
// rincian per faktor bersifat opsional, jadi halaman ini tidak boleh bergantung padanya.
const fallbackColor = { SANGAT_SEHAT: '#10b981', SEHAT: '#f59e0b', CUKUP_SEHAT: '#ef4444', KURANG_SEHAT: '#b91c1c' };
const accent = computed(() => result.value?.warna ?? fallbackColor[result.value?.status] ?? '#1b2559');
const labelOf = (key) => props.factors.find((f) => f.key === key)?.label ?? key;
const statusText = (s) => s.split('_').map((w) => w[0] + w.slice(1).toLowerCase()).join(' ');

// Laravel menaruh token CSRF di cookie XSRF-TOKEN; fetch harus mengirimnya kembali lewat header.
const xsrf = () => {
    const c = document.cookie.split('; ').find((x) => x.startsWith('XSRF-TOKEN='));
    return c ? decodeURIComponent(c.substring('XSRF-TOKEN='.length)) : '';
};

async function submit() {
    loading.value = true;
    errors.value = [];
    result.value = null;

    try {
        const res = await fetch('/prediksi', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-XSRF-TOKEN': xsrf() },
            body: JSON.stringify(form),
        });
        const body = await res.json().catch(() => ({}));

        if (res.ok && body.success) {
            result.value = body.data;
        } else if (body.errors) {
            errors.value = Array.isArray(body.errors) ? body.errors : Object.values(body.errors).flat();
        } else {
            errors.value = [body.message || 'Terjadi kesalahan. Coba lagi.'];
        }
    } catch {
        errors.value = ['Tidak dapat menghubungi server. Periksa koneksi Anda.'];
    } finally {
        loading.value = false;
    }
}
</script>

<template>
    <Head title="Prediksi" />

    <div class="page-head">
        <h1>Prediksi kesehatan organisasi</h1>
        <p>Beri skor 1 sampai 5 untuk tiap faktor (1 terendah, 5 tertinggi). Perhitungannya dilakukan oleh workflow n8n, terpisah dari skor asesmen.</p>
    </div>

    <div v-if="!configured" class="notice">Alamat webhook n8n belum diatur. Isi <code>N8N_PREDICT_URL</code> di file <code>.env</code>.</div>

    <form class="card" @submit.prevent="submit">
        <div class="field form-narrow">
            <label for="id_umkm">ID UMKM</label>
            <input id="id_umkm" v-model="form.id_umkm" type="text" placeholder="UMKM001" maxlength="7" required />
            <div class="hint">Format UMKM diikuti tiga angka, contoh UMKM001.</div>
        </div>

        <div v-for="f in factors" :key="f.key" class="q">
            <div class="q-text" :id="`f-${f.key}`">{{ f.label }}</div>
            <div class="choices" role="radiogroup" :aria-labelledby="`f-${f.key}`">
                <label v-for="n in 5" :key="n">
                    <input type="radio" :name="f.key" :value="n" v-model="form[f.key]" />
                    <span>{{ n }}</span>
                </label>
            </div>
        </div>

        <div v-if="errors.length" class="notice" role="alert" style="margin-top: 1rem">
            <div v-for="e in errors" :key="e">{{ e }}</div>
        </div>

        <div style="margin-top: 1.25rem">
            <button class="btn" :disabled="!ready || loading || !configured">{{ loading ? 'Menghitung...' : 'Hitung prediksi' }}</button>
        </div>
    </form>

    <section v-if="result" class="card" :style="{ borderLeft: `6px solid ${accent}` }" aria-live="polite">
        <h2>Hasil untuk {{ result.id_umkm }}</h2>
        <div class="hero-score">
            <span class="hero-num" style="font-size: clamp(3.5rem, 10vw, 5.5rem)">{{ result.total_skor }}</span>
            <span class="hero-of">dari 30</span>
            <span class="hero-status" :style="{ color: accent }">{{ result.label }}</span>
        </div>
        <p class="muted">Status: {{ statusText(result.status) }}</p>
        <p v-if="result.rekomendasi"><strong>{{ result.rekomendasi }}</strong></p>

        <h3 v-if="result.detail_per_faktor" style="margin-top: 1.25rem">Skor per faktor</h3>
        <div v-if="result.detail_per_faktor" class="bars">
            <div v-for="(value, key) in result.detail_per_faktor" :key="key" class="bar-row">
                <span class="name">{{ labelOf(key) }}</span>
                <div class="bar-track"><span class="bar-fill" :style="{ width: value * 20 + '%' }"></span></div>
                <div class="bar-num">{{ value }}</div>
            </div>
        </div>
    </section>
</template>
