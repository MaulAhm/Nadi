<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import Field from '../../Components/Field.vue';

const form = useForm({ username: '', password: '', remember: false });
const submit = () => form.post('/masuk', { onFinish: () => form.reset('password') });
</script>

<template>
    <Head title="Masuk" />
    <h1>Masuk</h1>
    <p class="lead">Gunakan nama pengguna dan kata sandi dari akun Anda.</p>
    <form @submit.prevent="submit">
        <Field label="Nama pengguna" id="username" :error="form.errors.username">
            <input id="username" v-model="form.username" type="text" autocomplete="username" autofocus required />
        </Field>
        <Field label="Kata sandi" id="password" :error="form.errors.password">
            <input id="password" v-model="form.password" type="password" autocomplete="current-password" required />
        </Field>
        <label class="check field"><input type="checkbox" v-model="form.remember" /> Ingat saya di perangkat ini</label>
        <button class="btn" :disabled="form.processing">Masuk</button>
    </form>
    <p class="guest-foot">Pemilik usaha baru? <Link href="/daftar">Buat akun</Link></p>
</template>
