<script setup>
defineProps({ label: String, error: String, hint: String, id: String });
</script>

<template>
    <div class="field">
        <label :for="id">{{ label }}</label>
        <slot />
        <div v-if="hint && !error" class="hint">{{ hint }}</div>
        <div v-if="error" class="error" role="alert">{{ error }}</div>
    </div>
</template>
