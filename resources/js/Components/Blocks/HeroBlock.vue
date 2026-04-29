<script setup>
defineProps({
    title: { type: String, default: '' },
    subtitle: { type: String, default: '' },
    image: { type: String, default: '' },
    cta_text: { type: String, default: '' },
    cta_url: { type: String, default: '' },
    previewMode: { type: Boolean, default: false },
})
</script>

<template>
    <section class="hero-block">
        <div class="hero-block__content">
            <p class="hero-block__eyebrow">Hero Block</p>
            <h2 class="hero-block__title">{{ title }}</h2>
            <p v-if="subtitle" class="hero-block__subtitle">{{ subtitle }}</p>
            <a v-if="cta_text && cta_url" class="hero-block__button" :href="previewMode ? '#' : cta_url">
                {{ cta_text }}
            </a>
        </div>

        <div v-if="image" class="hero-block__media">
            <img :src="image" :alt="title || 'Hero image'" class="hero-block__image">
        </div>
    </section>
</template>

<style scoped>
.hero-block {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1.5rem;
    align-items: center;
    padding: 2rem;
    border-radius: 1.5rem;
    background: color-mix(in srgb, var(--color-primary) 16%, white);
}

.hero-block__eyebrow {
    margin: 0 0 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: var(--color-secondary);
    font-size: 0.8rem;
    font-weight: 700;
}

.hero-block__title {
    margin: 0;
    color: var(--color-text);
    font-size: clamp(2rem, 3vw, 3rem);
    line-height: 1.05;
}

.hero-block__subtitle {
    margin: 1rem 0 0;
    color: color-mix(in srgb, var(--color-text) 78%, white);
    font-size: 1rem;
    line-height: 1.7;
}

.hero-block__button {
    display: inline-flex;
    margin-top: 1.5rem;
    padding: 0.9rem 1.2rem;
    border-radius: 999px;
    background: var(--color-primary);
    color: white;
    text-decoration: none;
    font-weight: 700;
}

.hero-block__media {
    min-height: 220px;
}

.hero-block__image {
    width: 100%;
    height: 100%;
    max-height: 320px;
    object-fit: cover;
    border-radius: 1.25rem;
    box-shadow: 0 20px 50px rgba(15, 23, 42, 0.15);
}
</style>
