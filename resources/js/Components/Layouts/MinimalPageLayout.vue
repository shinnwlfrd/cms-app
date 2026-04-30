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
        default: '#ffffff',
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
    <div class="minimal-shell" :style="{ backgroundColor: backgroundColor }">
        <UniversalNavbar v-if="showNavbar" :navbar="page.props.theme?.navbar" />
        <div v-if="!fullBleed" class="minimal-shell__line" :style="{ background: gradientStyle }" />
        <main class="minimal-shell__content" :class="{ 'minimal-shell__content--full': fullBleed }">
            <h1 v-if="showTitle && title" class="minimal-title">{{ title }}</h1>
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
    margin-top: -5rem;
}

.minimal-shell__content {
    max-width: 760px;
    margin: 0 auto;
    padding: 2.5rem 1.5rem 4rem;
}

.minimal-shell__content--full {
    max-width: none;
    padding-top: 0;
    padding-left: 0;
    padding-right: 0;
}

.minimal-title {
    font-size: 2rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 1.5rem;
    text-align: center;
}
</style>
