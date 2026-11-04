<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import Field from '../../Components/Field.vue';

const config = usePage().props.config;
const form = useForm({ name: '', industry: '', age_bracket: '' });
</script>

<template>
    <Head title="Daftarkan usaha" />
    <div class="page-head">
        <h1>Daftarkan usaha</h1>
        <p>Satu akun pemilik dapat mendaftarkan satu usaha.</p>
    </div>
    <form class="card form-narrow" @submit.prevent="form.post('/usaha')">
        <Field label="Nama usaha" id="name" :error="form.errors.name">
            <input id="name" v-model="form.name" type="text" required />
        </Field>
        <Field label="Industri" id="industry" :error="form.errors.industry">
            <select id="industry" v-model="form.industry" required>
                <option value="" disabled>Pilih industri</option>
                <option v-for="(label, key) in config.industries" :key="key" :value="Number(key)">{{ label }}</option>
            </select>
        </Field>
        <Field label="Usia usaha" id="age_bracket" :error="form.errors.age_bracket">
            <select id="age_bracket" v-model="form.age_bracket" required>
                <option value="" disabled>Pilih usia usaha</option>
                <option v-for="(label, key) in config.ages" :key="key" :value="Number(key)">{{ label }}</option>
            </select>
        </Field>
        <button class="btn" :disabled="form.processing">Simpan usaha</button>
    </form>
</template>
