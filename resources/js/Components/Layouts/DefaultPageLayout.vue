<script setup>
defineProps({
    gradientStyle: {
        type: String,
        default: 'var(--color-primary)',
    },
})
</script>

<template>
    <div class="page-frame">
        <div class="page-frame__accent" :style="{ background: gradientStyle }" />
        <main class="page-frame__body">
            <slot />
        </main>
    </div>
</template>

<style scoped>
.page-frame {
    min-height: 100vh;
    background: #f8fafc;
}

.page-frame__accent {
    height: 14rem;
}

.page-frame__body {
    max-width: 1120px;
    margin: -6rem auto 0;
    padding: 0 1.5rem 3rem;
}
</style>
