<script setup>
import { usePage } from '@inertiajs/vue3'
import UniversalNavbar from '@/Components/UniversalNavbar.vue'

defineProps({
    title: {
        type: String,
        default: '',
    },
    gradientStyle: {
        type: String,
        default: 'var(--gradient-primary)',
    },
    backgroundColor: {
        type: String,
        default: '#f4f7fb',
    },
    fullBleed: {
        type: Boolean,
        default: false,
    },
    showTitle: {
        type: Boolean,
        default: true,
    },
    showNavbar: {
        type: Boolean,
        default: true,
    },
})

const page = usePage()
</script>

<template>
    <div class="landing-shell" :style="{ background: `radial-gradient(circle at top left, rgba(255, 255, 255, 0.35), transparent 40%), ${backgroundColor}` }">
        <UniversalNavbar v-if="showNavbar" :navbar="page.props.theme?.navbar" />
        <header v-if="!fullBleed" class="landing-shell__hero" :style="{ background: gradientStyle }">
            <div class="landing-shell__veil" />
            <div v-if="showTitle" class="landing-shell__heading">
                <p>Universal Theme Active</p>
                <h1>{{ title || 'Landing Layout' }}</h1>
            </div>
        </header>

        <main class="landing-shell__content" :class="{ 'landing-shell__content--full': fullBleed, 'landing-shell__content--hero': !fullBleed }">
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
    padding: 3.8rem 1.5rem 8rem;
    overflow: hidden;
    margin-top: -5rem;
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
    margin: 0 auto;
    padding: 0 1.5rem 4rem;
}

.landing-shell__content--hero {
    margin-top: -4rem;
}

.landing-shell__content--full {
    max-width: none;
    margin-top: 0;
    padding-top: 0;
    padding-left: 0;
    padding-right: 0;
}
</style>
