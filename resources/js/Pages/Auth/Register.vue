<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import Field from '../../Components/Field.vue';

const form = useForm({ username: '', age: '', gender: '', password: '', password_confirmation: '' });
const submit = () => form.post('/daftar', { onFinish: () => form.reset('password', 'password_confirmation') });
</script>

<template>
    <Head title="Buat akun pemilik" />
    <h1>Buat akun pemilik</h1>
    <p class="lead">Setelah ini Anda mendaftarkan usaha dan menambahkan akun karyawan.</p>
    <form @submit.prevent="submit">
        <Field label="Nama pengguna" id="username" :error="form.errors.username" hint="Dipakai untuk masuk.">
            <input id="username" v-model="form.username" type="text" autocomplete="username" required />
        </Field>
        <Field label="Usia" id="age" :error="form.errors.age">
            <input id="age" v-model="form.age" type="number" min="15" max="90" required />
        </Field>
        <Field label="Jenis kelamin" id="gender" :error="form.errors.gender">
            <select id="gender" v-model="form.gender" required>
                <option value="" disabled>Pilih</option>
                <option value="1">Laki-laki</option>
                <option value="2">Perempuan</option>
            </select>
        </Field>
        <Field label="Kata sandi" id="password" :error="form.errors.password" hint="Minimal 8 karakter.">
            <input id="password" v-model="form.password" type="password" autocomplete="new-password" required />
        </Field>
        <Field label="Ulangi kata sandi" id="password_confirmation">
            <input id="password_confirmation" v-model="form.password_confirmation" type="password" autocomplete="new-password" required />
        </Field>
        <button class="btn" :disabled="form.processing">Buat akun</button>
    </form>
    <p class="guest-foot">Sudah punya akun? <Link href="/masuk">Masuk</Link></p>
</template>
