<script setup>
defineProps({
    gradientStyle: {
        type: String,
        default: 'var(--color-primary)',
    },
})
</script>

<template>
    <div class="minimal-shell">
        <div class="minimal-shell__line" :style="{ background: gradientStyle }" />
        <main class="minimal-shell__content">
            <slot />
        </main>
    </div>
</template>

<style scoped>
.minimal-shell {
    min-height: 100vh;
    background: white;
}

.minimal-shell__line {
    height: 0.5rem;
}

.minimal-shell__content {
    max-width: 760px;
    margin: 0 auto;
    padding: 2.5rem 1.5rem 4rem;
}
</style>
