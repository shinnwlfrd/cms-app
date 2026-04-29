<script setup>
const props = defineProps({
    modelValue: {
        type: Object,
        default: () => ({}),
    },
})

const emit = defineEmits(['update:modelValue'])

function update(field, value) {
    emit('update:modelValue', { ...props.modelValue, [field]: value })
}
</script>

<template>
    <div class="field-grid">
        <label class="field">
            <span class="field__label">Judul</span>
            <input class="field__control" type="text" :value="modelValue.title" @input="update('title', $event.target.value)">
        </label>

        <label class="field">
            <span class="field__label">Subjudul</span>
            <input class="field__control" type="text" :value="modelValue.subtitle" @input="update('subtitle', $event.target.value)">
        </label>

        <label class="field">
            <span class="field__label">URL Gambar</span>
            <input class="field__control" type="text" :value="modelValue.image" @input="update('image', $event.target.value)">
        </label>

        <label class="field">
            <span class="field__label">Teks Tombol</span>
            <input class="field__control" type="text" :value="modelValue.cta_text" @input="update('cta_text', $event.target.value)">
        </label>

        <label class="field">
            <span class="field__label">URL Tombol</span>
            <input class="field__control" type="url" :value="modelValue.cta_url" @input="update('cta_url', $event.target.value)">
        </label>
    </div>
</template>
