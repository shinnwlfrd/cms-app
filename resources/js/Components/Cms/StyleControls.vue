<script setup>
const props = defineProps({
    modelValue: {
        type: Object,
        required: true,
    },
    title: {
        type: String,
        default: 'Styling',
    },
})

const emit = defineEmits(['update:modelValue'])

function update(path, value) {
    const next = structuredClone(props.modelValue)
    let current = next

    for (let index = 0; index < path.length - 1; index += 1) {
        current = current[path[index]]
    }

    current[path[path.length - 1]] = value
    emit('update:modelValue', next)
}
</script>

<template>
    <div class="style-controls">
        <h4 class="style-controls__title">{{ title }}</h4>

        <div class="field-grid field-grid--two">
            <label class="field">
                <span class="field__label">Background</span>
                <select class="field__control" :value="modelValue.color_mode" @change="update(['color_mode'], $event.target.value)">
                    <option value="transparent">Transparent</option>
                    <option value="theme">Theme</option>
                    <option value="custom">Custom</option>
                    <option value="image">Image</option>
                </select>
            </label>

            <label v-if="modelValue.color_mode === 'theme'" class="field">
                <span class="field__label">Theme color</span>
                <select class="field__control" :value="modelValue.theme_color" @change="update(['theme_color'], $event.target.value)">
                    <option value="primary">Primary</option>
                    <option value="secondary">Secondary</option>
                    <option value="text">Text</option>
                </select>
            </label>

            <label v-else-if="modelValue.color_mode === 'custom'" class="field">
                <span class="field__label">Custom color</span>
                <div class="color-row">
                    <input class="color-row__picker" type="color" :value="modelValue.custom_color" @input="update(['custom_color'], $event.target.value)">
                    <input class="field__control" type="text" :value="modelValue.custom_color" @input="update(['custom_color'], $event.target.value)">
                </div>
            </label>

            <label v-else-if="modelValue.color_mode === 'image'" class="field">
                <span class="field__label">URL Image</span>
                <input class="field__control" type="text" :value="modelValue.background_image" @input="update(['background_image'], $event.target.value)">
            </label>

            <label class="field">
                <span class="field__label">Gradient</span>
                <select class="field__control" :value="modelValue.gradient_type" @change="update(['gradient_type'], $event.target.value)">
                    <option value="none">None</option>
                    <option value="linear">Linear</option>
                    <option value="radial">Radial</option>
                </select>
            </label>
        </div>

        <div v-if="modelValue.gradient_type !== 'none'" class="field-grid field-grid--two">
            <label class="field">
                <span class="field__label">Angle</span>
                <input class="field__control" type="number" :value="modelValue.gradient_angle" @input="update(['gradient_angle'], $event.target.valueAsNumber)">
            </label>

            <div class="field">
                <span class="field__label">Gradient stops</span>
                <div class="field-grid">
                    <div v-for="(stop, index) in modelValue.gradient_stops" :key="index" class="field-grid field-grid--two">
                        <div class="color-row">
                            <input class="color-row__picker" type="color" :value="stop.color" @input="update(['gradient_stops', index, 'color'], $event.target.value)">
                            <input class="field__control" type="text" :value="stop.color" @input="update(['gradient_stops', index, 'color'], $event.target.value)">
                        </div>
                        <input class="field__control" type="number" min="0" max="100" :value="stop.position" @input="update(['gradient_stops', index, 'position'], $event.target.valueAsNumber)">
                    </div>
                </div>
            </div>
        </div>

        <div class="field-grid field-grid--two">
            <label class="field">
                <span class="field__label">Width</span>
                <div class="field-grid field-grid--two">
                    <input class="field__control" type="number" :value="modelValue.width_value" @input="update(['width_value'], $event.target.valueAsNumber)">
                    <select class="field__control" :value="modelValue.width_unit" @change="update(['width_unit'], $event.target.value)">
                        <option value="%">%</option>
                        <option value="px">px</option>
                    </select>
                </div>
            </label>

            <label class="field">
                <span class="field__label">Height</span>
                <input class="field__control" type="number" :value="modelValue.height" @input="update(['height'], $event.target.valueAsNumber)">
            </label>
        </div>

        <div class="field-grid field-grid--two">
            <label class="field">
                <span class="field__label">Opacity</span>
                <input class="field__control" type="number" min="0" max="1" step="0.05" :value="modelValue.opacity" @input="update(['opacity'], Number($event.target.value))">
            </label>

            <label class="field">
                <span class="field__label">Shadow</span>
                <input class="field__control" type="number" min="0" max="60" :value="modelValue.shadow" @input="update(['shadow'], $event.target.valueAsNumber)">
            </label>
        </div>

        <div class="field-grid field-grid--two">
            <label class="field">
                <span class="field__label">Border width</span>
                <input class="field__control" type="number" min="0" max="40" :value="modelValue.border_width" @input="update(['border_width'], $event.target.valueAsNumber)">
            </label>

            <label class="field">
                <span class="field__label">Border radius</span>
                <input class="field__control" type="number" min="0" max="120" :value="modelValue.border_radius" @input="update(['border_radius'], $event.target.valueAsNumber)">
            </label>
        </div>

        <label class="field">
            <span class="field__label">Border color</span>
            <div class="color-row">
                <input class="color-row__picker" type="color" :value="modelValue.border_color" @input="update(['border_color'], $event.target.value)">
                <input class="field__control" type="text" :value="modelValue.border_color" @input="update(['border_color'], $event.target.value)">
            </div>
        </label>

        <div class="field-grid field-grid--two">
            <div class="field">
                <span class="field__label">Padding</span>
                <div class="field-grid field-grid--two">
                    <input class="field__control" type="number" :value="modelValue.padding.top" @input="update(['padding', 'top'], $event.target.valueAsNumber)" placeholder="Top">
                    <input class="field__control" type="number" :value="modelValue.padding.right" @input="update(['padding', 'right'], $event.target.valueAsNumber)" placeholder="Right">
                    <input class="field__control" type="number" :value="modelValue.padding.bottom" @input="update(['padding', 'bottom'], $event.target.valueAsNumber)" placeholder="Bottom">
                    <input class="field__control" type="number" :value="modelValue.padding.left" @input="update(['padding', 'left'], $event.target.valueAsNumber)" placeholder="Left">
                </div>
            </div>

            <div class="field">
                <span class="field__label">Margin</span>
                <div class="field-grid field-grid--two">
                    <input class="field__control" type="number" :value="modelValue.margin.top" @input="update(['margin', 'top'], $event.target.valueAsNumber)" placeholder="Top">
                    <input class="field__control" type="number" :value="modelValue.margin.right" @input="update(['margin', 'right'], $event.target.valueAsNumber)" placeholder="Right">
                    <input class="field__control" type="number" :value="modelValue.margin.bottom" @input="update(['margin', 'bottom'], $event.target.valueAsNumber)" placeholder="Bottom">
                    <input class="field__control" type="number" :value="modelValue.margin.left" @input="update(['margin', 'left'], $event.target.valueAsNumber)" placeholder="Left">
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.style-controls {
    display: grid;
    gap: 1rem;
    padding: 1rem;
    border: 1px solid var(--ui-border);
    border-radius: 1rem;
    background: color-mix(in srgb, white 92%, var(--ui-bg));
}

.style-controls__title {
    margin: 0;
    font-size: 0.95rem;
}
</style>
