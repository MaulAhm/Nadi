<script setup>
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ done: Boolean, finished: Boolean, sections: Array, progress: Object, isOwner: Boolean });

const form = useForm({ answers: {} });
const step = ref(0);

const section = computed(() => props.sections[step.value]);
const isLast = computed(() => step.value === props.sections.length - 1);
const sectionComplete = computed(() => section.value?.questions.every((q) => form.answers[q.code] !== undefined));

// Kesalahan dari server untuk satu pertanyaan, mis. kunci "answers.OH7"
const errorFor = (code) => form.errors[`answers.${code}`];

const next = () => { if (sectionComplete.value) { step.value++; window.scrollTo({ top: 0 }); } };
const back = () => { step.value--; window.scrollTo({ top: 0 }); };
const submit = () => form.post('/asesmen');
</script>

<template>
    <Head title="Asesmen" />

    <div v-if="done">
        <div class="page-head">
            <h1>{{ finished ? 'Asesmen selesai' : 'Jawaban Anda sudah tersimpan' }}</h1>
        </div>
        <div class="card">
            <p v-if="finished">Semua anggota usaha sudah mengisi.
                <template v-if="isOwner"> Hasilnya ada di <Link href="/ringkasan">Ringkasan</Link>.</template>
            </p>
            <p v-else>Asesmen menunggu anggota lain. Sudah mengisi: {{ progress.responded }} dari {{ progress.members }}.
                <template v-if="isOwner"> Pantau karyawan di halaman <Link href="/tim">Tim</Link>.</template>
            </p>
        </div>
    </div>

    <div v-else>
        <div class="page-head">
            <h1>Asesmen organisasi</h1>
            <p>Bagian {{ step + 1 }} dari {{ sections.length }}. Jawab sesuai kondisi sebenarnya.</p>
        </div>

        <div class="steps" aria-hidden="true">
            <i v-for="(s, i) in sections" :key="i" :class="{ done: i < step, now: i === step }"></i>
        </div>

        <section class="card" v-if="section">
            <h2>{{ section.title }}</h2>
            <p class="muted">{{ section.desc }}</p>

            <div v-for="q in section.questions" :key="q.code" class="q">
                <div class="q-text" :id="`q-${q.code}`">{{ q.text }}</div>
                <div class="choices" role="radiogroup" :aria-labelledby="`q-${q.code}`">
                    <label v-for="o in q.options" :key="o.value">
                        <input type="radio" :name="q.code" :value="o.value" v-model="form.answers[q.code]" />
                        <span>{{ o.label }}</span>
                    </label>
                </div>
                <div v-if="errorFor(q.code)" class="error" role="alert">{{ errorFor(q.code) }}</div>
            </div>

            <div class="row between" style="margin-top: 1.25rem">
                <button v-if="step > 0" type="button" class="btn ghost" @click="back">Kembali</button>
                <span v-else></span>
                <button v-if="!isLast" type="button" class="btn" :disabled="!sectionComplete" @click="next">Lanjut</button>
                <button v-else type="button" class="btn" :disabled="!sectionComplete || form.processing" @click="submit">Kirim jawaban</button>
            </div>
            <p v-if="!sectionComplete" class="hint">Jawab semua pertanyaan di bagian ini untuk melanjutkan.</p>
        </section>
    </div>
</template>
