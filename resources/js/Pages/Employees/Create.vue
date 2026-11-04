<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import Field from '../../Components/Field.vue';

const form = useForm({ username: '', gender: '', age: '', password: '' });
</script>

<template>
    <Head title="Tambah karyawan" />
    <div class="page-head">
        <h1>Tambah karyawan</h1>
        <p>Karyawan masuk dengan nama pengguna dan kata sandi ini. Bila asesmen sudah selesai, asesmen dibuka kembali agar karyawan baru bisa ikut mengisi.</p>
    </div>
    <form class="card form-narrow" @submit.prevent="form.post('/tim')">
        <Field label="Nama pengguna" id="username" :error="form.errors.username">
            <input id="username" v-model="form.username" type="text" required />
        </Field>
        <Field label="Jenis kelamin" id="gender" :error="form.errors.gender">
            <select id="gender" v-model="form.gender" required>
                <option value="" disabled>Pilih</option>
                <option value="1">Laki-laki</option>
                <option value="2">Perempuan</option>
            </select>
        </Field>
        <Field label="Usia" id="age" :error="form.errors.age">
            <input id="age" v-model="form.age" type="number" min="15" max="90" required />
        </Field>
        <Field label="Kata sandi awal" id="password" :error="form.errors.password" hint="Minimal 8 karakter.">
            <input id="password" v-model="form.password" type="password" autocomplete="new-password" required />
        </Field>
        <button class="btn" :disabled="form.processing">Buat akun karyawan</button>
    </form>
</template>
