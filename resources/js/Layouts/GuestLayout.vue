<script setup>
import { usePage } from '@inertiajs/vue3';
const page = usePage();
</script>

<template>
    <div class="guest">
        <div class="guest-card">
            <div class="brand-big">Nadi</div>
            <p class="lead">Periksa kesehatan usaha Anda dari enam sisi, bersama tim.</p>
            <div v-if="page.props.flash.error" class="notice">{{ page.props.flash.error }}</div>
            <slot />
        </div>
    </div>
</template>
