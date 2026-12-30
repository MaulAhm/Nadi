<script setup>
import { computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import Logo from '../Components/Logo.vue';
import ChatWidget from '../Components/ChatWidget.vue';

const page = usePage();
const auth = computed(() => page.props.auth);
const flash = computed(() => page.props.flash);

const tabs = computed(() => {
    if (!auth.value) return [];
    if (auth.value.role === 'employee') return [{ href: '/asesmen', label: 'Asesmen' }];
    const t = [
        { href: '/ringkasan', label: 'Ringkasan' },
        { href: '/faktor', label: 'Enam faktor' },
        { href: '/rekomendasi', label: 'Rekomendasi' },
        { href: '/prediksi', label: 'Prediksi' },
        { href: '/asesmen', label: 'Asesmen' },
        { href: '/usaha', label: 'Usaha' },
        { href: '/tim', label: 'Tim' },
    ];
    // Admin tidak punya usaha sendiri.
    return auth.value.role === 'admin' ? t.filter((x) => ['/ringkasan', '/prediksi'].includes(x.href)) : t;
});

const isActive = (href) => page.url === href || page.url.startsWith(href + '/') || page.url.startsWith(href + '?');
const logout = () => router.post('/keluar');
</script>

<template>
    <header class="topbar">
        <div class="topbar-inner">
            <Link href="/" class="brand"><Logo :size="28" /> Nadi</Link>
            <div class="who" v-if="auth">
                <span>{{ auth.username }}<template v-if="auth.umkm">, {{ auth.umkm }}</template></span>
                <button type="button" @click="logout">Keluar</button>
            </div>
        </div>
        <nav class="tabs" aria-label="Menu utama">
            <Link v-for="t in tabs" :key="t.href" :href="t.href" :class="{ active: isActive(t.href) }">{{ t.label }}</Link>
        </nav>
    </header>

    <div class="flash" aria-live="polite">
        <div v-if="flash.success" class="ok">{{ flash.success }}</div>
        <div v-if="flash.error" class="err">{{ flash.error }}</div>
    </div>

    <main><slot /></main>

    <ChatWidget v-if="auth" />
</template>
