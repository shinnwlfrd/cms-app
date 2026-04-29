<script setup>
import { computed } from 'vue'

const props = defineProps({
    title: { type: String, default: '' },
    video_url: { type: String, default: '' },
    description: { type: String, default: '' },
    previewMode: { type: Boolean, default: false },
})

const safeUrl = computed(() => {
    if (! props.video_url) {
        return ''
    }

    return props.video_url
})
</script>

<template>
    <section class="video-block">
        <div class="video-block__copy">
            <h3 v-if="title" class="video-block__title">{{ title }}</h3>
            <p v-if="description" class="video-block__description">{{ description }}</p>
        </div>

        <div class="video-block__frame">
            <iframe
                v-if="safeUrl"
                class="video-block__iframe"
                :src="safeUrl"
                :title="title || 'Video embed'"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen
            />
            <div v-else class="video-block__empty">
                URL video belum diisi.
            </div>
        </div>
    </section>
</template>

<style scoped>
.video-block {
    display: grid;
    gap: 1rem;
}

.video-block__title {
    margin: 0;
    color: var(--color-text);
    font-size: 1.5rem;
}

.video-block__description {
    margin: 0.75rem 0 0;
    color: color-mix(in srgb, var(--color-text) 75%, white);
    line-height: 1.7;
}

.video-block__frame {
    overflow: hidden;
    border-radius: 1.25rem;
    background: white;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
}

.video-block__iframe,
.video-block__empty {
    width: 100%;
    aspect-ratio: 16 / 9;
    border: 0;
}

.video-block__empty {
    display: grid;
    place-items: center;
    color: var(--ui-muted);
}
</style>
