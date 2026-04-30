<script setup>
/**
 * BlockBuilder
 *
 * Komponen inti admin CMS. Mengelola daftar blocks:
 * - Tambah block baru berdasarkan type
 * - Edit field tiap block via form dinamis
 * - Hapus block
 * - Reorder (naik / turun) via tombol
 *
 * Props:
 *   modelValue (Array)  — content blocks, format: [{ type, data }]
 *   schemas    (Array)  — dari BlockSchemaRegistry::all()
 *
 * Emits: update:modelValue
 */
import { ref, watch } from 'vue'
import BlockItem from '@/Components/BlockItem.vue'

const props = defineProps({
    modelValue: {
        type: Array,
        default: () => [],
    },
    schemas: {
        type: Array,
        default: () => [],
    },
})

const emit = defineEmits(['update:modelValue'])

const selectedType = ref(props.schemas[0]?.type ?? '')

watch(
    () => props.schemas,
    (schemas) => {
        if (! selectedType.value && schemas.length > 0) {
            selectedType.value = schemas[0].type
        }
    },
    { immediate: true }
)

function blocks() {
    return props.modelValue
}

function update(newBlocks) {
    emit('update:modelValue', newBlocks)
}

function addBlock() {
    if (! selectedType.value) return

    const schema = props.schemas.find(s => s.type === selectedType.value)
    if (! schema) return

    if (selectedType.value === 'feature_cards') {
        update([
            ...blocks(),
            {
                type: selectedType.value,
                data: {
                    section_title: '',
                    layout_mode: 'grid',
                    grid_columns: '3',
                    cards: [
                        { title: 'Card 1', body: '', x: '0', y: '0', padding: '20', margin: '0', width: '288', height: '220', background_color: '#ffffff' },
                        { title: 'Card 2', body: '', x: '34', y: '0', padding: '20', margin: '0', width: '288', height: '220', background_color: '#ffffff' },
                        { title: 'Card 3', body: '', x: '68', y: '0', padding: '20', margin: '0', width: '288', height: '220', background_color: '#ffffff' },
                    ],
                },
            },
        ])
        return
    }

    // Inisialisasi data block dengan nilai kosong untuk setiap field di schema
    const emptyData = Object.fromEntries(schema.fields.map((field) => [
        field.name,
        field.type === 'select'
            ? (field.options?.[0] ?? '')
            : field.type === 'array'
                ? []
                : '',
    ]))

    update([...blocks(), { type: selectedType.value, data: emptyData }])
}

function removeBlock(index) {
    const updated = blocks().filter((_, i) => i !== index)
    update(updated)
}

function moveUp(index) {
    if (index === 0) return
    const updated = [...blocks()]
    ;[updated[index - 1], updated[index]] = [updated[index], updated[index - 1]]
    update(updated)
}

function moveDown(index) {
    const list = blocks()
    if (index === list.length - 1) return
    const updated = [...list]
    ;[updated[index], updated[index + 1]] = [updated[index + 1], updated[index]]
    update(updated)
}

function updateBlockData(index, newData) {
    const updated = blocks().map((block, i) =>
        i === index ? { ...block, data: newData } : block
    )
    update(updated)
}

function getSchemaLabel(type) {
    return props.schemas.find(s => s.type === type)?.label ?? type
}

function getSchemaFields(type) {
    return props.schemas.find(s => s.type === type)?.fields ?? []
}
</script>

<template>
    <div class="builder">
        <div v-if="modelValue.length === 0" class="builder__empty">
            Belum ada block. Pilih jenis block dan klik "+ Tambah Block".
        </div>

        <BlockItem
            v-for="(block, index) in modelValue"
            :key="index"
            :block="block"
            :index="index"
            :total="modelValue.length"
            :label="getSchemaLabel(block.type)"
            :fields="getSchemaFields(block.type)"
            @update:data="newData => updateBlockData(index, newData)"
            @move-up="moveUp(index)"
            @move-down="moveDown(index)"
            @remove="removeBlock(index)"
            class="builder__item"
        />

        <div class="builder__adder">
            <select v-model="selectedType" class="builder__select">
                <option v-for="schema in schemas" :key="schema.type" :value="schema.type">
                    {{ schema.label }}
                </option>
            </select>
            <button class="button button--primary" @click="addBlock" type="button">+ Tambah Block</button>
        </div>
    </div>
</template>

<style scoped>
.builder {
    display: grid;
    gap: 1rem;
}

.builder__empty,
.builder__adder {
    padding: 1rem;
    border: 1px solid var(--ui-border);
    border-radius: 1rem;
    background: var(--ui-surface);
}

.builder__empty {
    border-style: dashed;
    color: var(--ui-muted);
    text-align: center;
}

.builder__item {
    margin-bottom: 0;
}

.builder__adder {
    display: flex;
    gap: 0.75rem;
    align-items: center;
}

.builder__select {
    flex: 1;
}
</style>
