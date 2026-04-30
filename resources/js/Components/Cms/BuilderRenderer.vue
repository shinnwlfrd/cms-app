<script setup>
import BuilderChart from '@/Components/Cms/BuilderChart.vue'

defineProps({
    sections: {
        type: Array,
        default: () => [],
    },
    dataPageSources: {
        type: Object,
        default: () => ({}),
    },
})

function styleConfigToCss(styles = {}) {
    const hasGradient = styles.gradient_type && styles.gradient_type !== 'none'
    const hasSolidBackground = styles.color_mode === 'theme' || styles.color_mode === 'custom'

    const background = hasGradient
        ? `${styles.gradient_type}-gradient(${styles.gradient_type === 'linear' ? `${styles.gradient_angle}deg, ` : ''}${(styles.gradient_stops ?? []).map((stop) => `${stop.color} ${stop.position}%`).join(', ')})`
        : hasSolidBackground
            ? styles.color_mode === 'theme'
                ? `var(--color-${styles.theme_color ?? 'primary'})`
                : styles.custom_color
            : styles.color_mode === 'image' && styles.background_image
                ? `url(${styles.background_image})`
            : undefined

    return {
        background,
        backgroundImage: !hasGradient && styles.color_mode === 'image' && styles.background_image ? `url(${styles.background_image})` : undefined,
        backgroundSize: styles.color_mode === 'image' && styles.background_image ? 'cover' : undefined,
        backgroundPosition: styles.color_mode === 'image' && styles.background_image ? 'center' : undefined,
        backgroundRepeat: styles.color_mode === 'image' && styles.background_image ? 'no-repeat' : undefined,
        color: styles.color_mode === 'theme' && styles.theme_color === 'text' ? 'var(--color-text)' : undefined,
        padding: `${styles.padding?.top ?? 0}px ${styles.padding?.right ?? 0}px ${styles.padding?.bottom ?? 0}px ${styles.padding?.left ?? 0}px`,
        margin: `${styles.margin?.top ?? 0}px ${styles.margin?.right ?? 0}px ${styles.margin?.bottom ?? 0}px ${styles.margin?.left ?? 0}px`,
        border: `${styles.border_width ?? 0}px solid ${styles.border_color ?? '#d7e3f0'}`,
        borderRadius: `${styles.border_radius ?? 0}px`,
        width: `${styles.width_value ?? 100}${styles.width_unit ?? '%'}`,
        minHeight: styles.height ? `${styles.height}px` : undefined,
        opacity: styles.opacity ?? 1,
        boxShadow: (styles.shadow ?? 0) > 0 ? `0 ${styles.shadow}px ${styles.shadow * 2}px rgba(15, 23, 42, 0.12)` : undefined,
    }
}

function componentSpanStyle(component) {
    return {
        '--desktop-span': component.spans?.desktop ?? 12,
        '--tablet-span': component.spans?.tablet ?? 12,
        '--mobile-span': component.spans?.mobile ?? 12,
    }
}

function sectionGridClass(section) {
    return `builder-renderer__grid--${section.row_mode ?? 'auto'}`
}

function headingTag(level) {
    return level || 'h2'
}

function videoAspect(aspectRatio) {
    return aspectRatio ?? '16:9'
}

function heroBackground(data) {
    if (data.background_mode === 'image' && data.background_image) {
        return {
            backgroundImage: `linear-gradient(rgba(15, 23, 42, ${data.overlay_opacity ?? 0}), rgba(15, 23, 42, ${data.overlay_opacity ?? 0})), url(${data.background_image})`,
            backgroundSize: 'cover',
            backgroundPosition: 'center',
        }
    }

    if (data.background_mode === 'gradient') {
        return {
            background: `linear-gradient(135deg, ${data.background_gradient_from}, ${data.background_gradient_to})`,
        }
    }

    return {
        background: data.background_color ?? '#2563eb',
    }
}
</script>

<template>
    <div class="builder-renderer">
        <section
            v-for="(section, sectionIndex) in sections"
            :key="`render-section-${sectionIndex}`"
            class="builder-renderer__section"
            :style="styleConfigToCss(section.styles)"
        >
            <div class="builder-renderer__grid" :class="sectionGridClass(section)">
                <div
                    v-for="(component, componentIndex) in section.components"
                    :key="`render-component-${sectionIndex}-${componentIndex}`"
                    class="builder-renderer__component"
                    :style="{ ...componentSpanStyle(component), ...styleConfigToCss(component.styles) }"
                >
                    <section
                        v-if="component.type === 'hero_banner'"
                        class="builder-hero"
                        :class="`builder-hero--${component.data.alignment}`"
                        :style="heroBackground(component.data)"
                    >
                        <div class="builder-hero__content">
                            <h2>{{ component.data.title }}</h2>
                            <p>{{ component.data.subtitle }}</p>
                            <a v-if="component.data.cta_text" class="builder-hero__cta" :href="component.data.cta_url || '#'">{{ component.data.cta_text }}</a>
                        </div>
                    </section>

                    <section v-else-if="component.type === 'text_block'" class="builder-text" :class="`builder-text--${component.data.align}`">
                        <component :is="headingTag(component.data.heading_level)" class="builder-text__heading">
                            {{ component.data.heading_text }}
                        </component>
                        <div class="builder-text__body" v-html="component.data.body" />
                    </section>

                    <section v-else-if="component.type === 'image_showcase'" class="builder-image">
                        <h3 v-if="component.data.title">{{ component.data.title }}</h3>
                        <div class="builder-image-showcase" :class="`builder-image-showcase--${component.data.display_mode}`">
                            <figure v-for="(image, imageIndex) in component.data.images" :key="imageIndex" class="builder-image__item">
                                <img :src="image.url" :alt="image.caption || component.data.title || 'image'">
                                <figcaption v-if="image.caption">{{ image.caption }}</figcaption>
                            </figure>
                        </div>
                    </section>

                    <section v-else-if="component.type === 'video_embed'" class="builder-video">
                        <h3 v-if="component.data.title">{{ component.data.title }}</h3>
                        <div class="builder-video__frame" :style="{ aspectRatio: videoAspect(component.data.aspect_ratio) }">
                            <iframe :src="component.data.video_url" :title="component.data.title || 'video'" allowfullscreen />
                        </div>
                        <p v-if="component.data.description">{{ component.data.description }}</p>
                    </section>

                    <article v-else-if="component.type === 'card'" class="builder-card" :class="`builder-card--${component.data.hover_effect}`">
                        <img v-if="component.data.image" class="builder-card__image" :src="component.data.image" :alt="component.data.title || 'card image'">
                        <h3>{{ component.data.title }}</h3>
                        <p>{{ component.data.description }}</p>
                        <a v-if="component.data.button_text" class="builder-card__button" :href="component.data.button_url || '#'">{{ component.data.button_text }}</a>
                    </article>

                    <BuilderChart
                        v-else-if="component.type === 'dashboard_chart'"
                        :data="component.data"
                        :data-page-sources="dataPageSources"
                    />
                </div>
            </div>
        </section>
    </div>
</template>

<style scoped>
.builder-renderer,
.builder-renderer__section {
    display: grid;
    gap: 0;
}

.builder-renderer__section,
.builder-renderer__component {
    min-width: 0;
}

.builder-renderer__grid {
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    gap: 1rem;
}

.builder-renderer__grid--dense {
    grid-auto-flow: row dense;
}

.builder-renderer__grid--stack {
    gap: 0;
}

.builder-renderer__grid--stack .builder-renderer__component {
    grid-column: 1 / -1;
}

.builder-renderer__component {
    grid-column: span var(--desktop-span);
}

.builder-hero,
.builder-card,
.builder-image,
.builder-video,
.builder-text {
    display: grid;
    gap: 1rem;
}

.builder-hero {
    padding: 2rem;
    min-height: 280px;
    color: white;
    align-items: end;
}

.builder-hero--center {
    text-align: center;
}

.builder-hero--right {
    text-align: right;
}

.builder-hero__content {
    max-width: 42rem;
}

.builder-hero__content h2,
.builder-hero__content p {
    margin: 0;
}

.builder-hero__cta,
.builder-card__button {
    display: inline-flex;
    margin-top: 0.5rem;
    padding: 0.8rem 1rem;
    border-radius: 999px;
    background: var(--color-primary);
    color: white;
    text-decoration: none;
    font-weight: 700;
}

.builder-text__heading,
.builder-text__body,
.builder-image h3,
.builder-video h3,
.builder-card h3,
.builder-card p,
.builder-video p {
    margin: 0;
}

.builder-text--center {
    text-align: center;
}

.builder-text--right {
    text-align: right;
}

.builder-image-showcase {
    display: grid;
    gap: 1rem;
}

.builder-image-showcase--grid,
.builder-image-showcase--carousel {
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
}

.builder-image-showcase img,
.builder-card__image {
    width: 100%;
    object-fit: cover;
}

.builder-video__frame {
    overflow: hidden;
    background: #0f172a;
}

.builder-video__frame iframe {
    width: 100%;
    height: 100%;
    border: 0;
}

.builder-card {
    padding: 1.25rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.builder-card--lift:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.1);
}

.builder-card--glow:hover {
    box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.2), 0 18px 34px rgba(37, 99, 235, 0.2);
}

.builder-card--border:hover {
    border-color: var(--color-primary);
}

@media (max-width: 1024px) {
    .builder-renderer__component {
        grid-column: span var(--tablet-span);
    }
}

@media (max-width: 720px) {
    .builder-renderer__grid {
        gap: 0.75rem;
    }

    .builder-renderer__component {
        grid-column: span var(--mobile-span);
    }
}
</style>
