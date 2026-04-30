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
        default: '#f8fafc',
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
    <div class="page-frame" :style="{ backgroundColor: backgroundColor }">
        <UniversalNavbar v-if="showNavbar" :navbar="page.props.theme?.navbar" />
        <div v-if="!fullBleed" class="page-frame__accent" :style="{ background: gradientStyle }" />
        <main class="page-frame__body" :class="{ 'page-frame__body--full': fullBleed, 'page-frame__body--with-accent': !fullBleed }">
            <h1 v-if="showTitle && title" class="page-title">{{ title }}</h1>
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
    margin-top: -5.5rem;
}

.page-frame__body {
    max-width: 1120px;
    margin: 0 auto;
    padding: 0 1.5rem 3rem;
}

.page-frame__body--with-accent {
    margin-top: -6rem;
}

.page-frame__body--full {
    max-width: none;
    margin-top: 0;
    padding-top: 0;
    padding-left: 0;
    padding-right: 0;
}

.page-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 2rem;
}
</style>
