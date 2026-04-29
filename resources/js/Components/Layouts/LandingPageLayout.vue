<script setup>
defineProps({
    gradientStyle: {
        type: String,
        default: 'var(--color-primary)',
    },
})
</script>

<template>
    <div class="landing-shell">
        <header class="landing-shell__hero" :style="{ background: gradientStyle }">
            <div class="landing-shell__veil" />
            <div class="landing-shell__heading">
                <p>Universal Theme Active</p>
                <h1>Landing Layout</h1>
            </div>
        </header>

        <main class="landing-shell__content">
            <slot />
        </main>
    </div>
</template>

<style scoped>
.landing-shell {
    min-height: 100vh;
    background:
        radial-gradient(circle at top left, rgba(255, 255, 255, 0.35), transparent 40%),
        #f4f7fb;
}

.landing-shell__hero {
    position: relative;
    padding: 5rem 1.5rem 8rem;
    overflow: hidden;
}

.landing-shell__veil {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, rgba(15, 23, 42, 0.08), rgba(15, 23, 42, 0.38));
}

.landing-shell__heading {
    position: relative;
    max-width: 1120px;
    margin: 0 auto;
    color: white;
}

.landing-shell__heading p {
    margin: 0 0 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.18em;
    font-size: 0.78rem;
}

.landing-shell__heading h1 {
    margin: 0;
    font-size: clamp(2.75rem, 6vw, 4.5rem);
    line-height: 0.95;
}

.landing-shell__content {
    max-width: 1120px;
    margin: -4rem auto 0;
    padding: 0 1.5rem 4rem;
}
</style>
