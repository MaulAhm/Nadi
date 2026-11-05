<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import Logo from '../Components/Logo.vue';

const page = usePage();
</script>

<template>
    <div class="auth">
        <aside class="auth-aside">
            <Link href="/" class="brand"><Logo :size="30" /> Nadi</Link>
            <div class="auth-copy">
                <h2>Periksa kesehatan usaha, bersama tim.</h2>
                <ul>
                    <li>Pemilik dan karyawan mengisi bagian masing-masing.</li>
                    <li>Skor 0 sampai 100 untuk enam sisi usaha.</li>
                    <li>Langkah yang bisa dikerjakan, dimulai dari sisi yang paling lemah.</li>
                </ul>
            </div>
            <svg class="auth-pulse" viewBox="0 0 600 90" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 45H230L246 45L260 12L282 78L298 28L312 45H600" />
            </svg>
        </aside>

        <div class="auth-main">
            <div class="auth-card">
                <Link href="/" class="back">Kembali ke beranda</Link>
                <div v-if="page.props.flash.error" class="notice">{{ page.props.flash.error }}</div>
                <slot />
            </div>
        </div>
    </div>
</template>
