<script setup>
import { Head, Link } from '@inertiajs/vue3';
defineProps({ umkm: Object });
</script>

<template>
    <Head title="Usaha" />
    <div class="page-head"><h1>Usaha</h1></div>

    <div v-if="!umkm" class="card empty">
        <h2>Belum ada usaha</h2>
        <p class="muted">Daftarkan usaha Anda untuk mulai mengisi asesmen.</p>
        <Link class="btn" href="/usaha/baru">Daftarkan usaha</Link>
    </div>

    <div v-else class="card">
        <h2>{{ umkm.name }}</h2>
        <table>
            <tbody>
                <tr><th scope="row">Industri</th><td>{{ umkm.industry }}</td></tr>
                <tr><th scope="row">Usia usaha</th><td>{{ umkm.age }}</td></tr>
                <tr><th scope="row">Terdaftar</th><td>{{ umkm.created }}</td></tr>
                <tr><th scope="row">Karyawan</th><td>{{ umkm.employees }} orang. <Link href="/tim">Kelola tim</Link></td></tr>
            </tbody>
        </table>
    </div>
</template>
