<script setup>
defineProps({
    heading: { type: String, default: '' },
    body: { type: String, default: '' },
    align: { type: String, default: 'left' },
})
</script>

<template>
    <section class="text-block" :class="`text-block--${align}`">
        <h3 v-if="heading" class="text-block__heading">{{ heading }}</h3>
        <p class="text-block__body">{{ body }}</p>
    </section>
</template>

<style scoped>
.text-block {
    padding: 1.75rem 0;
}

.text-block--center {
    text-align: center;
}

.text-block--right {
    text-align: right;
}

.text-block__heading {
    margin: 0 0 0.75rem;
    color: var(--color-text);
    font-size: 1.5rem;
}

.text-block__body {
    margin: 0;
    color: color-mix(in srgb, var(--color-text) 82%, white);
    white-space: pre-line;
    line-height: 1.9;
}
</style>
