<script setup>
/**
 * BlockItem
 *
 * Satu baris block di admin editor.
 * Menampilkan: label type, tombol reorder, tombol hapus,
 * dan form dinamis berdasarkan field definitions dari schema.
 *
 * Props:
 *   block   — { type, data }
 *   index   — posisi block di array
 *   total   — total jumlah blocks (untuk disable tombol up/down di ujung)
 *   label   — human-readable label dari schema
 *   fields  — array field definitions dari schema
 *
 * Emits:
 *   update:data — { ...updatedData }
 *   move-up
 *   move-down
 *   remove
 */
import { ref, watch } from 'vue'
import FeatureCardsForm from '@/Components/Forms/FeatureCardsForm.vue'
import HeroForm from '@/Components/Forms/HeroForm.vue'
import TextForm from '@/Components/Forms/TextForm.vue'

const props = defineProps({
    block:  { type: Object, required: true },
    index:  { type: Number, required: true },
    total:  { type: Number, required: true },
    label:  { type: String, default: '' },
    fields: { type: Array,  default: () => [] },
})

const emit = defineEmits(['update:data', 'move-up', 'move-down', 'remove'])

// Mapping type → form component khusus.
// Untuk block dengan field sederhana, GenericBlockForm (inline di bawah) sudah cukup.
// Gunakan form khusus jika block butuh UI lebih dari input biasa.
const formComponents = {
    feature_cards: FeatureCardsForm,
    hero: HeroForm,
    text: TextForm,
}

const localData = ref({ ...props.block.data })

watch(
    () => props.block.data,
    (value) => {
        localData.value = { ...value }
    },
    { deep: true }
)

watch(localData, (val) => {
    emit('update:data', { ...val })
}, { deep: true })

const isOpen = ref(true)

function toggleOpen() {
    isOpen.value = ! isOpen.value
}
</script>

<template>
    <div class="block-card">
        <div class="block-card__header" @click="toggleOpen">
            <span class="block-card__title">{{ label || block.type }}</span>

            <button
                class="button button--ghost"
                type="button"
                @click.stop="$emit('move-up')"
                :disabled="index === 0"
                title="Naik"
            >↑</button>

            <button
                class="button button--ghost"
                type="button"
                @click.stop="$emit('move-down')"
                :disabled="index === total - 1"
                title="Turun"
            >↓</button>

            <button
                class="button button--ghost-danger"
                type="button"
                @click.stop="$emit('remove')"
                title="Hapus block"
            >Hapus</button>

            <span>{{ isOpen ? '▲' : '▼' }}</span>
        </div>

        <div v-show="isOpen" class="block-card__body">
            <component
                v-if="formComponents[block.type]"
                :is="formComponents[block.type]"
                v-model="localData"
            />

            <template v-else>
                <div
                    v-for="field in fields"
                    :key="field.name"
                    class="field"
                >
                    <label class="field__label">
                        {{ field.label }}
                        <span v-if="field.required">*</span>
                    </label>

                    <textarea
                        v-if="field.type === 'textarea'"
                        class="field__control field__control--textarea"
                        v-model="localData[field.name]"
                    />

                    <select
                        v-else-if="field.type === 'select'"
                        class="field__control"
                        v-model="localData[field.name]"
                    >
                        <option value="">-- Pilih --</option>
                        <option v-for="opt in field.options" :key="opt" :value="opt">{{ opt }}</option>
                    </select>

                    <input
                        v-else
                        class="field__control"
                        v-model="localData[field.name]"
                        :type="field.type === 'url' ? 'url' : 'text'"
                    />
                </div>
            </template>
        </div>
    </div>
</template>

<style scoped>
.block-card {
    overflow: hidden;
    border: 1px solid var(--ui-border);
    border-radius: 1rem;
    background: var(--ui-surface);
}

.block-card__header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.85rem 1rem;
    background: var(--ui-soft);
    cursor: pointer;
}

.block-card__title {
    flex: 1;
    color: var(--color-text);
    font-weight: 700;
}

.block-card__body {
    display: grid;
    gap: 1rem;
    padding: 1rem;
}

.field {
    display: grid;
    gap: 0.45rem;
}

.field__label {
    color: var(--color-text);
    font-size: 0.9rem;
    font-weight: 600;
}

.field__label span {
    color: var(--ui-danger);
}
</style>
