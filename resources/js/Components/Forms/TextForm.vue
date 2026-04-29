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
            <span class="field__label">Judul Seksi</span>
            <input class="field__control" type="text" :value="modelValue.heading" @input="update('heading', $event.target.value)">
        </label>

        <label class="field">
            <span class="field__label">Konten</span>
            <textarea class="field__control field__control--textarea" :value="modelValue.body" @input="update('body', $event.target.value)"></textarea>
        </label>

        <label class="field">
            <span class="field__label">Perataan</span>
            <select class="field__control" :value="modelValue.align" @change="update('align', $event.target.value)">
                <option value="left">Kiri</option>
                <option value="center">Tengah</option>
                <option value="right">Kanan</option>
            </select>
        </label>
    </div>
</template>
