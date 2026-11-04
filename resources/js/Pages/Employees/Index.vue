<script setup>
import { Head, Link } from '@inertiajs/vue3';
defineProps({ umkm: String, employees: Array, progress: Object });
</script>

<template>
    <Head title="Tim" />
    <div class="page-head row between">
        <div>
            <h1>Tim {{ umkm }}</h1>
            <p>{{ progress.employees_done }} dari {{ progress.employees_total }} karyawan sudah mengisi asesmen.</p>
        </div>
        <Link class="btn" href="/tim/baru">Tambah karyawan</Link>
    </div>

    <div v-if="!employees.length" class="card empty">
        <h2>Belum ada karyawan</h2>
        <p class="muted">Tambahkan akun karyawan agar mereka bisa mengisi bagian asesmennya. Pertanyaan tentang kepemimpinan dan tempat kerja dijawab oleh karyawan.</p>
        <Link class="btn" href="/tim/baru">Tambah karyawan</Link>
    </div>

    <div v-else class="card table-wrap">
        <table>
            <thead><tr><th>Nama pengguna</th><th>Jenis kelamin</th><th>Usia</th><th>Asesmen</th></tr></thead>
            <tbody>
                <tr v-for="e in employees" :key="e.id">
                    <td>{{ e.username }}</td>
                    <td>{{ e.gender }}</td>
                    <td>{{ e.age }}</td>
                    <td><span class="tag" :class="e.done ? 'baik' : 'cukup'">{{ e.done ? 'Sudah mengisi' : 'Belum mengisi' }}</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
