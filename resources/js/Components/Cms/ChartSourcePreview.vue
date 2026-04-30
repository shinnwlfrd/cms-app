<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue'

const props = defineProps({
    modelValue: {
        type: Object,
        required: true,
    },
    pageOptions: {
        type: Array,
        default: () => [],
    },
})

const emit = defineEmits(['update:modelValue'])

const loading = ref(false)
const error = ref('')
const externalPreview = ref({ fields: [], rows: [] })
let previewTimer = null
let requestId = 0

const internalSource = computed(() => props.pageOptions.find((page) => page.slug === props.modelValue.internal_page_slug))
const availableFields = computed(() => {
    if (props.modelValue.source_type === 'internal') {
        return (internalSource.value?.data_schema ?? []).map((field) => field.name)
    }

    return externalPreview.value.fields
})

const previewRows = computed(() => {
    if (props.modelValue.source_type === 'internal') {
        return internalSource.value?.sample_entries ?? []
    }

    return externalPreview.value.rows
})

watch(
    () => [props.modelValue.source_type, props.modelValue.api_url, props.modelValue.json_root],
    ([sourceType, apiUrl]) => {
        if (previewTimer) {
            window.clearTimeout(previewTimer)
            previewTimer = null
        }

        if (sourceType !== 'external' || !apiUrl) {
            externalPreview.value = { fields: [], rows: [] }
            error.value = ''
            loading.value = false
            return
        }

        previewTimer = window.setTimeout(async () => {
            const currentRequestId = ++requestId
            loading.value = true
            error.value = ''

            try {
                const response = await fetch(`/cms/chart-preview?url=${encodeURIComponent(props.modelValue.api_url)}&root=${encodeURIComponent(props.modelValue.json_root ?? '')}`)
                const payload = await response.json()

                if (currentRequestId !== requestId) {
                    return
                }

                if (!response.ok) {
                    throw new Error(payload.message ?? 'Gagal memuat preview chart.')
                }

                externalPreview.value = {
                    fields: payload.fields ?? [],
                    rows: payload.rows ?? [],
                }
            } catch (fetchError) {
                if (currentRequestId !== requestId) {
                    return
                }

                error.value = fetchError instanceof Error ? fetchError.message : 'Gagal memuat preview chart.'
                externalPreview.value = { fields: [], rows: [] }
            } finally {
                if (currentRequestId === requestId) {
                    loading.value = false
                }
            }
        }, 350)
    },
    { immediate: true }
)

onBeforeUnmount(() => {
    if (previewTimer) {
        window.clearTimeout(previewTimer)
    }
})

function update(field, value) {
    emit('update:modelValue', {
        ...props.modelValue,
        [field]: value,
    })
}
</script>

<template>
    <div class="chart-preview">
        <div class="field-grid field-grid--two">
            <label class="field">
                <span class="field__label">Sumbu X</span>
                <select class="field__control" :value="modelValue.x_field" @change="update('x_field', $event.target.value)">
                    <option value="">-- Pilih field --</option>
                    <option v-for="field in availableFields" :key="`x-${field}`" :value="field">{{ field }}</option>
                </select>
            </label>

            <label class="field">
                <span class="field__label">Sumbu Y</span>
                <select class="field__control" :value="modelValue.y_field" @change="update('y_field', $event.target.value)">
                    <option value="">-- Pilih field --</option>
                    <option v-for="field in availableFields" :key="`y-${field}`" :value="field">{{ field }}</option>
                </select>
            </label>
        </div>

        <div v-if="loading" class="chart-preview__state">Memuat preview data...</div>
        <div v-else-if="error" class="chart-preview__state chart-preview__state--error">{{ error }}</div>
        <div v-else-if="previewRows.length === 0" class="chart-preview__state">Belum ada contoh data.</div>

        <div v-else class="chart-preview__table-wrap">
            <table class="chart-preview__table">
                <thead>
                    <tr>
                        <th v-for="field in availableFields" :key="field">{{ field }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(row, index) in previewRows" :key="index">
                        <td v-for="field in availableFields" :key="`${index}-${field}`">{{ row[field] }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<style scoped>
.chart-preview {
    display: grid;
    gap: 1rem;
}

.chart-preview__state {
    padding: 1rem;
    border-radius: 1rem;
    background: #f8fafc;
    color: var(--ui-muted);
}

.chart-preview__state--error {
    color: var(--ui-danger);
}

.chart-preview__table-wrap {
    overflow-x: auto;
}

.chart-preview__table {
    width: 100%;
    border-collapse: collapse;
}

.chart-preview__table th,
.chart-preview__table td {
    padding: 0.75rem;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
}
</style>
