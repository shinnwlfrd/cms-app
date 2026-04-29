<script setup>
import { computed } from 'vue'

const props = defineProps({
    title: { type: String, default: '' },
    summary: { type: String, default: '' },
    metric_one_label: { type: String, default: '' },
    metric_one_value: { type: String, default: '0' },
    metric_two_label: { type: String, default: '' },
    metric_two_value: { type: String, default: '0' },
    metric_three_label: { type: String, default: '' },
    metric_three_value: { type: String, default: '0' },
    metric_four_label: { type: String, default: '' },
    metric_four_value: { type: String, default: '0' },
    accent: { type: String, default: 'primary' },
})

function normalizeValue(value) {
    const number = Number.parseInt(value, 10)

    if (Number.isNaN(number)) {
        return 0
    }

    return Math.max(0, Math.min(100, number))
}

const items = computed(() => [
    { label: props.metric_one_label, value: normalizeValue(props.metric_one_value) },
    { label: props.metric_two_label, value: normalizeValue(props.metric_two_value) },
    { label: props.metric_three_label, value: normalizeValue(props.metric_three_value) },
    { label: props.metric_four_label, value: normalizeValue(props.metric_four_value) },
])

const accentColor = computed(() => `var(--color-${props.accent === 'secondary' ? 'secondary' : 'primary'})`)
</script>

<template>
    <section class="chart-block">
        <div class="chart-block__header">
            <div>
                <p class="chart-block__eyebrow">Dashboard</p>
                <h3>{{ title }}</h3>
            </div>
            <p v-if="summary" class="chart-block__summary">{{ summary }}</p>
        </div>

        <div class="chart-block__bars">
            <div v-for="item in items" :key="item.label" class="chart-block__item">
                <div class="chart-block__meta">
                    <span>{{ item.label }}</span>
                    <strong>{{ item.value }}%</strong>
                </div>
                <div class="chart-block__track">
                    <span class="chart-block__fill" :style="{ width: `${item.value}%`, background: accentColor }" />
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.chart-block {
    padding: 1.4rem;
    border-radius: 1.4rem;
    background: white;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
}

.chart-block__header {
    display: grid;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
}

.chart-block__eyebrow {
    margin: 0 0 0.4rem;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    font-size: 0.76rem;
    font-weight: 700;
    color: var(--color-secondary);
}

.chart-block__header h3 {
    margin: 0;
    color: var(--color-text);
}

.chart-block__summary {
    margin: 0;
    color: color-mix(in srgb, var(--color-text) 75%, white);
    line-height: 1.7;
}

.chart-block__bars {
    display: grid;
    gap: 1rem;
}

.chart-block__meta {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 0.45rem;
    color: var(--color-text);
}

.chart-block__track {
    width: 100%;
    height: 0.8rem;
    overflow: hidden;
    border-radius: 999px;
    background: #e2e8f0;
}

.chart-block__fill {
    display: block;
    height: 100%;
    border-radius: inherit;
}
</style>
