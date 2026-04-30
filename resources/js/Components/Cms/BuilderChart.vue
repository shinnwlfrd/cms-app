<script setup>
import { computed, onMounted, ref, watch } from 'vue'

const props = defineProps({
    data: {
        type: Object,
        required: true,
    },
    dataPageSources: {
        type: Object,
        default: () => ({}),
    },
})

const loading = ref(false)
const error = ref('')
const points = ref([])

const maxValue = computed(() => Math.max(...points.value.map((point) => Number(point.value) || 0), 1))
const pieSegments = computed(() => {
    const total = points.value.reduce((sum, point) => sum + Number(point.value || 0), 0) || 1
    let start = 0

    return points.value.map((point, index) => {
        const value = Number(point.value || 0)
        const portion = value / total
        const end = start + portion * Math.PI * 2
        const segment = { ...point, start, end, color: pieColor(index) }
        start = end
        return segment
    })
})

watch(() => props.data, loadData, { deep: true, immediate: true })

onMounted(loadData)

async function loadData() {
    loading.value = true
    error.value = ''

    try {
        if (props.data.source_type === 'internal') {
            points.value = resolveInternalData()
        } else {
            points.value = await fetchExternalData()
        }
    } catch (fetchError) {
        error.value = fetchError instanceof Error ? fetchError.message : 'Gagal memuat data chart.'
        points.value = []
    } finally {
        loading.value = false
    }
}

function resolveInternalData() {
    const source = props.dataPageSources?.[props.data.internal_page_slug]
    if (!source) {
        return []
    }

    return (source.data_entries ?? []).map((entry) => ({
        label: entry[props.data.x_field] ?? '',
        value: Number(entry[props.data.y_field] ?? 0),
    }))
}

async function fetchExternalData() {
    if (!props.data.api_url) {
        return []
    }

    const response = await fetch(`/cms/chart-data?url=${encodeURIComponent(props.data.api_url)}&root=${encodeURIComponent(props.data.json_root ?? '')}&x_field=${encodeURIComponent(props.data.x_field ?? '')}&y_field=${encodeURIComponent(props.data.y_field ?? '')}`)
    const payload = await response.json()

    if (!response.ok) {
        throw new Error(payload.message ?? 'Gagal mengambil data API.')
    }

    return payload.items ?? []
}

function pieColor(index) {
    const palette = ['#2563eb', '#0f766e', '#f59e0b', '#dc2626', '#7c3aed']
    return palette[index % palette.length]
}

function polarToCartesian(centerX, centerY, radius, angleInRadians) {
    return {
        x: centerX + radius * Math.cos(angleInRadians - Math.PI / 2),
        y: centerY + radius * Math.sin(angleInRadians - Math.PI / 2),
    }
}

function describeArc(start, end) {
    const startPoint = polarToCartesian(60, 60, 52, end)
    const endPoint = polarToCartesian(60, 60, 52, start)
    const largeArcFlag = end - start <= Math.PI ? '0' : '1'

    return `M 60 60 L ${startPoint.x} ${startPoint.y} A 52 52 0 ${largeArcFlag} 0 ${endPoint.x} ${endPoint.y} Z`
}
</script>

<template>
    <section class="builder-chart">
        <div class="builder-chart__header">
            <div>
                <p class="builder-chart__eyebrow">Grafik</p>
                <h3>{{ data.title }}</h3>
            </div>
            <p v-if="data.summary" class="builder-chart__summary">{{ data.summary }}</p>
        </div>

        <div v-if="loading" class="builder-chart__state">Memuat data chart...</div>
        <div v-else-if="error" class="builder-chart__state builder-chart__state--error">{{ error }}</div>
        <div v-else-if="points.length === 0" class="builder-chart__state">Belum ada data chart.</div>

        <div v-else-if="data.chart_type === 'bar'" class="builder-chart__bars">
            <div v-for="point in points" :key="point.label" class="builder-chart__bar-item">
                <div class="builder-chart__meta">
                    <span>{{ point.label }}</span>
                    <strong>{{ point.value }}</strong>
                </div>
                <div class="builder-chart__track">
                    <span class="builder-chart__fill" :style="{ width: `${(point.value / maxValue) * 100}%`, background: data.accent_color }" />
                </div>
            </div>
        </div>

        <svg v-else-if="data.chart_type === 'line'" viewBox="0 0 320 180" class="builder-chart__line">
            <polyline
                fill="none"
                :stroke="data.accent_color"
                stroke-width="4"
                stroke-linecap="round"
                stroke-linejoin="round"
                :points="points.map((point, index) => `${20 + (index * (280 / Math.max(points.length - 1, 1)))},${150 - ((point.value / maxValue) * 120)}`).join(' ')"
            />
            <circle
                v-for="(point, index) in points"
                :key="`${point.label}-${index}`"
                :cx="20 + (index * (280 / Math.max(points.length - 1, 1)))"
                :cy="150 - ((point.value / maxValue) * 120)"
                r="5"
                :fill="data.accent_color"
            />
        </svg>

        <div v-else class="builder-chart__pie-wrap">
            <svg viewBox="0 0 120 120" class="builder-chart__pie">
                <path
                    v-for="segment in pieSegments"
                    :key="segment.label"
                    :d="describeArc(segment.start, segment.end)"
                    :fill="segment.color"
                />
            </svg>

            <div class="builder-chart__legend">
                <div v-for="segment in pieSegments" :key="segment.label" class="builder-chart__legend-item">
                    <span class="builder-chart__legend-color" :style="{ background: segment.color }" />
                    <span>{{ segment.label }}: {{ segment.value }}</span>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.builder-chart {
    display: grid;
    gap: 1rem;
    padding: 1.25rem;
    border-radius: 1.25rem;
    background: white;
}

.builder-chart__header {
    display: grid;
    gap: 0.75rem;
}

.builder-chart__eyebrow {
    margin: 0 0 0.35rem;
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--color-secondary);
}

.builder-chart__header h3,
.builder-chart__summary {
    margin: 0;
}

.builder-chart__bars {
    display: grid;
    gap: 0.9rem;
}

.builder-chart__meta {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 0.35rem;
}

.builder-chart__track {
    height: 0.8rem;
    border-radius: 999px;
    background: #e2e8f0;
    overflow: hidden;
}

.builder-chart__fill {
    display: block;
    height: 100%;
}

.builder-chart__line {
    width: 100%;
    height: auto;
    border-radius: 1rem;
    background: #f8fafc;
}

.builder-chart__state {
    padding: 1rem;
    border-radius: 1rem;
    background: #f8fafc;
    color: var(--ui-muted);
}

.builder-chart__state--error {
    color: var(--ui-danger);
}

.builder-chart__pie-wrap {
    display: grid;
    gap: 1rem;
}

.builder-chart__pie {
    width: 220px;
    max-width: 100%;
    margin: 0 auto;
}

.builder-chart__legend {
    display: grid;
    gap: 0.45rem;
}

.builder-chart__legend-item {
    display: flex;
    align-items: center;
    gap: 0.6rem;
}

.builder-chart__legend-color {
    width: 0.9rem;
    height: 0.9rem;
    border-radius: 999px;
}
</style>
