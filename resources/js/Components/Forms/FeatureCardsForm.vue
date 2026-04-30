<script setup>
import { computed, watch } from 'vue'

const props = defineProps({
    modelValue: {
        type: Object,
        default: () => ({}),
    },
})

const emit = defineEmits(['update:modelValue'])

const MIN_CARDS = 1
const MAX_CARDS = 12

const normalizedValue = computed(() => {
    const cards = Array.isArray(props.modelValue.cards) && props.modelValue.cards.length > 0
        ? props.modelValue.cards
        : buildLegacyCards(props.modelValue)

    return {
        section_title: props.modelValue.section_title ?? '',
        layout_mode: props.modelValue.layout_mode === 'coordinates' ? 'coordinates' : 'grid',
        grid_columns: ['2', '3', '4'].includes(String(props.modelValue.grid_columns ?? '3'))
            ? String(props.modelValue.grid_columns ?? '3')
            : '3',
        cards: cards.length > 0 ? cards.map(normalizeCard) : [createCard(1), createCard(2), createCard(3)],
    }
})

const cardCount = computed({
    get: () => normalizedValue.value.cards.length,
    set: (value) => resizeCards(Number(value)),
})

watch(
    normalizedValue,
    (value) => {
        if (JSON.stringify(value) !== JSON.stringify(props.modelValue)) {
            emit('update:modelValue', value)
        }
    },
    { deep: true, immediate: true }
)

function createCard(index) {
    return {
        title: `Card ${index}`,
        body: '',
        x: String(((index - 1) % 3) * 34),
        y: String(Math.floor((index - 1) / 3) * 34),
        padding: '20',
        margin: '0',
        width: '288',
        height: '220',
        background_color: '#ffffff',
    }
}

function buildLegacyCards(value) {
    const legacyCards = [
        { title: value.card_one_title, body: value.card_one_body },
        { title: value.card_two_title, body: value.card_two_body },
        { title: value.card_three_title, body: value.card_three_body },
    ].filter((card) => card.title || card.body)

    return legacyCards
}

function normalizeCard(card, index = 0) {
    return {
        title: card?.title ?? `Card ${index + 1}`,
        body: card?.body ?? '',
        x: sanitizeCoordinate(card?.x, ((index % 3) * 34)),
        y: sanitizeCoordinate(card?.y, (Math.floor(index / 3) * 34)),
        padding: sanitizeDimension(card?.padding, 20),
        margin: sanitizeDimension(card?.margin, 0),
        width: sanitizeDimension(card?.width, 288),
        height: sanitizeDimension(card?.height, 220),
        background_color: sanitizeColor(card?.background_color, '#ffffff'),
    }
}

function sanitizeCoordinate(value, fallback) {
    const parsed = Number(value)

    if (! Number.isFinite(parsed)) {
        return String(fallback)
    }

    return String(Math.max(0, Math.min(100, parsed)))
}

function sanitizeDimension(value, fallback) {
    const parsed = Number(value)

    if (! Number.isFinite(parsed)) {
        return String(fallback)
    }

    return String(Math.max(0, Math.min(1200, parsed)))
}

function sanitizeColor(value, fallback) {
    return /^#[0-9a-fA-F]{6}$/.test(String(value))
        ? String(value).toLowerCase()
        : fallback
}

function updateField(field, value) {
    emit('update:modelValue', {
        ...normalizedValue.value,
        [field]: value,
    })
}

function updateCard(index, field, value) {
    const cards = normalizedValue.value.cards.map((card, cardIndex) => {
        if (cardIndex !== index) {
            return card
        }

        return {
            ...card,
            [field]: field === 'x' || field === 'y'
                ? sanitizeCoordinate(value, 0)
                : ['padding', 'margin', 'width', 'height'].includes(field)
                    ? sanitizeDimension(value, 0)
                    : field === 'background_color'
                        ? sanitizeColor(value, '#ffffff')
                        : value,
        }
    })

    emit('update:modelValue', {
        ...normalizedValue.value,
        cards,
    })
}

function resizeCards(value) {
    const total = Math.max(MIN_CARDS, Math.min(MAX_CARDS, Number.isFinite(value) ? value : normalizedValue.value.cards.length))
    const cards = [...normalizedValue.value.cards]

    if (cards.length < total) {
        while (cards.length < total) {
            cards.push(createCard(cards.length + 1))
        }
    } else if (cards.length > total) {
        cards.length = total
    }

    emit('update:modelValue', {
        ...normalizedValue.value,
        cards,
    })
}

function addCard() {
    resizeCards(normalizedValue.value.cards.length + 1)
}

function removeCard(index) {
    if (normalizedValue.value.cards.length <= MIN_CARDS) {
        return
    }

    const cards = normalizedValue.value.cards.filter((_, cardIndex) => cardIndex !== index)

    emit('update:modelValue', {
        ...normalizedValue.value,
        cards,
    })
}
</script>

<template>
    <div class="field-grid">
        <label class="field">
            <span class="field__label">Judul seksi</span>
            <input
                class="field__control"
                type="text"
                :value="normalizedValue.section_title"
                @input="updateField('section_title', $event.target.value)"
            >
        </label>

        <div class="field-grid field-grid--two">
            <label class="field">
                <span class="field__label">Mode penempatan</span>
                <select
                    class="field__control"
                    :value="normalizedValue.layout_mode"
                    @change="updateField('layout_mode', $event.target.value)"
                >
                    <option value="grid">Grid</option>
                    <option value="coordinates">Koordinat</option>
                </select>
            </label>

            <label class="field">
                <span class="field__label">Jumlah card</span>
                <input
                    class="field__control"
                    type="number"
                    min="1"
                    max="12"
                    :value="cardCount"
                    @input="cardCount = $event.target.valueAsNumber"
                >
            </label>
        </div>

        <label v-if="normalizedValue.layout_mode === 'grid'" class="field">
            <span class="field__label">Kolom grid</span>
            <select
                class="field__control"
                :value="normalizedValue.grid_columns"
                @change="updateField('grid_columns', $event.target.value)"
            >
                <option value="2">2 kolom</option>
                <option value="3">3 kolom</option>
                <option value="4">4 kolom</option>
            </select>
        </label>

        <div class="card-editor">
            <div class="card-editor__header">
                <span class="field__label">Daftar card</span>
                <button class="button button--ghost" type="button" @click="addCard">
                    Tambah card
                </button>
            </div>

            <div
                v-for="(card, index) in normalizedValue.cards"
                :key="`feature-card-${index}`"
                class="card-editor__item"
            >
                <div class="card-editor__item-header">
                    <strong>Card {{ index + 1 }}</strong>
                    <button class="button button--ghost-danger" type="button" @click="removeCard(index)">
                        Hapus
                    </button>
                </div>

                <div class="field-grid">
                    <label class="field">
                        <span class="field__label">Judul</span>
                        <input
                            class="field__control"
                            type="text"
                            :value="card.title"
                            @input="updateCard(index, 'title', $event.target.value)"
                        >
                    </label>

                    <label class="field">
                        <span class="field__label">Isi</span>
                        <textarea
                            class="field__control field__control--textarea"
                            :value="card.body"
                            @input="updateCard(index, 'body', $event.target.value)"
                        />
                    </label>

                    <div v-if="normalizedValue.layout_mode === 'coordinates'" class="field-grid field-grid--two">
                        <label class="field">
                            <span class="field__label">Koordinat X (%)</span>
                            <input
                                class="field__control"
                                type="number"
                                min="0"
                                max="100"
                                :value="card.x"
                                @input="updateCard(index, 'x', $event.target.value)"
                            >
                        </label>

                        <label class="field">
                            <span class="field__label">Koordinat Y (%)</span>
                            <input
                                class="field__control"
                                type="number"
                                min="0"
                                max="100"
                                :value="card.y"
                                @input="updateCard(index, 'y', $event.target.value)"
                            >
                        </label>
                    </div>

                    <div class="field-grid field-grid--two">
                        <label class="field">
                            <span class="field__label">Padding (px)</span>
                            <input
                                class="field__control"
                                type="number"
                                min="0"
                                max="1200"
                                :value="card.padding"
                                @input="updateCard(index, 'padding', $event.target.value)"
                            >
                        </label>

                        <label class="field">
                            <span class="field__label">Margin (px)</span>
                            <input
                                class="field__control"
                                type="number"
                                min="0"
                                max="1200"
                                :value="card.margin"
                                @input="updateCard(index, 'margin', $event.target.value)"
                            >
                        </label>
                    </div>

                    <div class="field-grid field-grid--two">
                        <label class="field">
                            <span class="field__label">Lebar (px)</span>
                            <input
                                class="field__control"
                                type="number"
                                min="0"
                                max="1200"
                                :value="card.width"
                                @input="updateCard(index, 'width', $event.target.value)"
                            >
                        </label>

                        <label class="field">
                            <span class="field__label">Tinggi (px)</span>
                            <input
                                class="field__control"
                                type="number"
                                min="0"
                                max="1200"
                                :value="card.height"
                                @input="updateCard(index, 'height', $event.target.value)"
                            >
                        </label>
                    </div>

                    <label class="field">
                        <span class="field__label">Warna card</span>
                        <div class="color-row">
                            <input
                                class="color-row__picker"
                                type="color"
                                :value="card.background_color"
                                @input="updateCard(index, 'background_color', $event.target.value)"
                            >
                            <input
                                class="field__control"
                                type="text"
                                :value="card.background_color"
                                @input="updateCard(index, 'background_color', $event.target.value)"
                            >
                        </div>
                    </label>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.card-editor {
    display: grid;
    gap: 1rem;
}

.card-editor__header,
.card-editor__item-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
}

.card-editor__item {
    display: grid;
    gap: 1rem;
    padding: 1rem;
    border: 1px solid var(--ui-border);
    border-radius: 1rem;
    background: color-mix(in srgb, white 88%, var(--ui-bg));
}
</style>
