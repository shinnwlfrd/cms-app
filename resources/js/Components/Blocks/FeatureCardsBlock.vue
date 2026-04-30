<script setup>
import { computed } from 'vue'

const props = defineProps({
    section_title: { type: String, default: '' },
    layout_mode: { type: String, default: 'grid' },
    grid_columns: { type: [String, Number], default: '3' },
    cards: { type: Array, default: () => [] },
    card_one_title: { type: String, default: '' },
    card_one_body: { type: String, default: '' },
    card_two_title: { type: String, default: '' },
    card_two_body: { type: String, default: '' },
    card_three_title: { type: String, default: '' },
    card_three_body: { type: String, default: '' },
})

const normalizedCards = computed(() => {
    const sourceCards = (props.cards?.length ?? 0) > 0
        ? props.cards
        : [
            { title: props.card_one_title, body: props.card_one_body },
            { title: props.card_two_title, body: props.card_two_body },
            { title: props.card_three_title, body: props.card_three_body },
        ].filter((card) => card.title || card.body)

    return sourceCards.map((card, index) => ({
        title: card?.title ?? `Card ${index + 1}`,
        body: card?.body ?? '',
        x: clampCoordinate(card?.x),
        y: clampCoordinate(card?.y),
        padding: clampDimension(card?.padding, 20),
        margin: clampDimension(card?.margin, 0),
        width: clampDimension(card?.width, 288),
        height: clampDimension(card?.height, 220),
        background_color: normalizeColor(card?.background_color, '#ffffff'),
    }))
})

const isCoordinateMode = computed(() => props.layout_mode === 'coordinates')

const gridStyle = computed(() => ({
    '--cards-columns': clampGridColumns(props.grid_columns),
}))

const coordinateHeight = computed(() => {
    const bottomEdge = normalizedCards.value.reduce((max, card) => Math.max(max, Number(card.y)), 0)
    return `${Math.max(26, 18 + (bottomEdge * 0.22))}rem`
})

function clampCoordinate(value) {
    const parsed = Number(value)

    if (! Number.isFinite(parsed)) {
        return 0
    }

    return Math.max(0, Math.min(100, parsed))
}

function clampGridColumns(value) {
    const parsed = Number(value)

    if (! Number.isFinite(parsed)) {
        return 3
    }

    return Math.max(2, Math.min(4, parsed))
}

function clampDimension(value, fallback) {
    const parsed = Number(value)

    if (! Number.isFinite(parsed)) {
        return fallback
    }

    return Math.max(0, Math.min(1200, parsed))
}

function normalizeColor(value, fallback) {
    return /^#[0-9a-fA-F]{6}$/.test(String(value))
        ? String(value).toLowerCase()
        : fallback
}

function cardStyle(card) {
    return {
        padding: `${card.padding}px`,
        margin: `${card.margin}px`,
        width: isCoordinateMode.value ? `${card.width}px` : '100%',
        minHeight: `${card.height}px`,
        background: card.background_color,
    }
}
</script>

<template>
    <section class="cards-block">
        <h3 class="cards-block__title">{{ section_title }}</h3>

        <div
            v-if="!isCoordinateMode"
            class="cards-block__grid"
            :style="gridStyle"
        >
            <article
                v-for="(card, index) in normalizedCards"
                :key="`${card.title}-${index}`"
                class="cards-block__card"
                :style="cardStyle(card)"
            >
                <p class="cards-block__index">Card</p>
                <h4>{{ card.title }}</h4>
                <p>{{ card.body }}</p>
            </article>
        </div>

        <div v-else class="cards-block__canvas" :style="{ minHeight: coordinateHeight }">
            <article
                v-for="(card, index) in normalizedCards"
                :key="`${card.title}-${index}`"
                class="cards-block__card cards-block__card--floating"
                :style="{ ...cardStyle(card), left: `${card.x}%`, top: `${card.y}%` }"
            >
                <p class="cards-block__index">Card</p>
                <h4>{{ card.title }}</h4>
                <p>{{ card.body }}</p>
            </article>
        </div>
    </section>
</template>

<style scoped>
.cards-block {
    display: grid;
    gap: 1rem;
}

.cards-block__title {
    margin: 0;
    color: var(--color-text);
    font-size: 1.8rem;
}

.cards-block__grid {
    display: grid;
    grid-template-columns: repeat(var(--cards-columns, 3), minmax(0, 1fr));
    gap: 1rem;
}

.cards-block__canvas {
    position: relative;
}

.cards-block__card {
    border-radius: 1.25rem;
    border: 1px solid color-mix(in srgb, var(--color-primary) 12%, white);
    box-shadow: 0 16px 30px rgba(15, 23, 42, 0.06);
    overflow: hidden;
}

.cards-block__index {
    margin: 0 0 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    font-size: 0.74rem;
    color: var(--color-secondary);
    font-weight: 700;
}

.cards-block__card--floating {
    position: absolute;
    transform: translate(-0%, -0%);
}

.cards-block__card h4 {
    margin: 0 0 0.55rem;
    color: var(--color-text);
}

.cards-block__card p:last-child {
    margin: 0;
    color: color-mix(in srgb, var(--color-text) 75%, white);
    line-height: 1.75;
}

@media (max-width: 900px) {
    .cards-block__grid {
        grid-template-columns: 1fr;
    }

    .cards-block__canvas {
        display: grid;
        gap: 1rem;
        min-height: 0 !important;
    }

    .cards-block__card--floating {
        position: static;
        width: auto;
    }
}
</style>
