<script setup>
defineProps({
    title: { type: String, default: '' },
    image_url: { type: String, default: '' },
    caption: { type: String, default: '' },
})
</script>

<template>
    <section class="image-block">
        <h3 v-if="title" class="image-block__title">{{ title }}</h3>
        <img class="image-block__image" :src="image_url" :alt="title || 'Image block'">
        <p v-if="caption" class="image-block__caption">{{ caption }}</p>
    </section>
</template>

<style scoped>
.image-block {
    display: grid;
    gap: 1rem;
    padding: 1.25rem;
    border-radius: 1.25rem;
    background: white;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
}

.image-block__title {
    margin: 0;
    color: var(--color-text);
}

.image-block__image {
    width: 100%;
    border-radius: 1rem;
    object-fit: cover;
    max-height: 520px;
}

.image-block__caption {
    margin: 0;
    color: color-mix(in srgb, var(--color-text) 75%, white);
    line-height: 1.7;
}
</style>
