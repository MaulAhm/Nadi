<script setup>
import { nextTick, ref } from 'vue';

const open = ref(false);
const input = ref('');
const loading = ref(false);
const error = ref('');
const messages = ref([]); // { role: 'user' | 'assistant', content }
const log = ref(null);
const field = ref(null);

const suggestions = ['Bagaimana cara mengisi asesmen?', 'Bagaimana menambah karyawan?', 'Apa arti skor kesehatan?'];

// Laravel menaruh token CSRF di cookie XSRF-TOKEN; fetch harus mengirimnya kembali lewat header.
const xsrf = () => {
    const c = document.cookie.split('; ').find((x) => x.startsWith('XSRF-TOKEN='));
    return c ? decodeURIComponent(c.substring('XSRF-TOKEN='.length)) : '';
};

const scrollDown = () => nextTick(() => { if (log.value) log.value.scrollTop = log.value.scrollHeight; });

async function toggle() {
    open.value = !open.value;
    if (open.value) { await nextTick(); field.value?.focus(); }
}

async function send(text) {
    const message = (text ?? input.value).trim();
    if (!message || loading.value) return;

    error.value = '';
    input.value = '';
    const history = messages.value.slice(-10).map(({ role, content }) => ({ role, content }));
    messages.value.push({ role: 'user', content: message });
    loading.value = true;
    scrollDown();

    try {
        const res = await fetch('/chat', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-XSRF-TOKEN': xsrf() },
            body: JSON.stringify({ message, history }),
        });
        const body = await res.json().catch(() => ({}));

        if (res.ok && body.reply) {
            messages.value.push({ role: 'assistant', content: body.reply });
        } else if (res.status === 429 && !body.error) {
            error.value = 'Terlalu banyak pesan. Tunggu sebentar lalu coba lagi.';
        } else if (body.errors) {
            error.value = Object.values(body.errors).flat()[0];
        } else {
            error.value = body.error || 'Terjadi kesalahan. Coba lagi.';
        }
    } catch {
        error.value = 'Tidak dapat menghubungi server. Periksa koneksi Anda.';
    } finally {
        loading.value = false;
        scrollDown();
    }
}
</script>

<template>
    <div class="chat">
        <button v-if="!open" class="chat-fab" type="button" aria-haspopup="dialog" @click="toggle">Tanya Nadi</button>

        <section v-else class="chat-panel" role="dialog" aria-label="Asisten Nadi" @keydown.esc="open = false">
            <header class="chat-head">
                <div>
                    <strong>Asisten Nadi</strong>
                    <span>Asisten AI, jawabannya bisa keliru</span>
                </div>
                <button type="button" class="chat-close" aria-label="Tutup asisten" @click="toggle">&times;</button>
            </header>

            <div ref="log" class="chat-log" aria-live="polite">
                <template v-if="!messages.length">
                    <p class="chat-hint">Tanyakan cara memakai Nadi. Jangan menulis data pribadi atau kata sandi.</p>
                    <div class="chat-chips">
                        <button v-for="s in suggestions" :key="s" type="button" class="chat-chip" @click="send(s)">{{ s }}</button>
                    </div>
                </template>
                <div v-for="(m, i) in messages" :key="i" class="chat-msg" :class="m.role">{{ m.content }}</div>
                <div v-if="loading" class="chat-msg assistant">Sedang menulis jawaban...</div>
                <div v-if="error" class="chat-error" role="alert">{{ error }}</div>
            </div>

            <form class="chat-form" @submit.prevent="send()">
                <input ref="field" v-model="input" type="text" maxlength="500" placeholder="Tulis pertanyaan" aria-label="Pertanyaan Anda" />
                <button class="btn" :disabled="loading || !input.trim()">Kirim</button>
            </form>
        </section>
    </div>
</template>
