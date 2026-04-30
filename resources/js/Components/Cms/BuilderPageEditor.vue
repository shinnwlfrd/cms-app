<script setup>
import { ref } from 'vue'
import ComponentDataFields from '@/Components/Cms/ComponentDataFields.vue'
import StyleControls from '@/Components/Cms/StyleControls.vue'
import { componentDefinitions, createComponent, createSection } from '@/cmsBuilder'
import { useToast } from '@/composables/useToast'

const props = defineProps({
    modelValue: {
        type: Array,
        required: true,
    },
    pageOptions: {
        type: Array,
        default: () => [],
    },
})

const emit = defineEmits(['update:modelValue'])
const toast = useToast()

const selectedType = ref(componentDefinitions[0].type)
const collapsedSections = ref({})
const collapsedComponents = ref({})

function isSectionCollapsed(index) {
    return collapsedSections.value[index] ?? false
}

function toggleSectionCollapse(index) {
    collapsedSections.value[index] = !isSectionCollapsed(index)
}

function isComponentCollapsed(sectionIndex, componentIndex) {
    const key = `${sectionIndex}-${componentIndex}`
    return collapsedComponents.value[key] ?? false
}

function toggleComponentCollapse(sectionIndex, componentIndex) {
    const key = `${sectionIndex}-${componentIndex}`
    collapsedComponents.value[key] = !isComponentCollapsed(sectionIndex, componentIndex)
}

function collapseAll() {
    props.modelValue.forEach((section, sectionIndex) => {
        collapsedSections.value[sectionIndex] = true
        ;(section.components ?? []).forEach((_, componentIndex) => {
            collapsedComponents.value[`${sectionIndex}-${componentIndex}`] = true
        })
    })
}

function expandAll() {
    collapsedSections.value = {}
    collapsedComponents.value = {}
}

function update(sections) {
    emit('update:modelValue', sections)
}

function patchSection(sectionIndex, patch) {
    update(props.modelValue.map((section, index) => (index === sectionIndex ? { ...section, ...patch } : section)))
}

function addSection() {
    update([...props.modelValue, createSection(props.modelValue.length)])
}

function removeSection(sectionIndex) {
    update(props.modelValue.filter((_, index) => index !== sectionIndex))
}

function moveSection(sectionIndex, direction) {
    const next = [...props.modelValue]
    const swapIndex = sectionIndex + direction
    ;[next[sectionIndex], next[swapIndex]] = [next[swapIndex], next[sectionIndex]]
    update(next)
}

function duplicateSection(sectionIndex) {
    const original = props.modelValue[sectionIndex]
    const clone = JSON.parse(JSON.stringify(original))
    clone.name = `${clone.name} (salinan)`
    const next = [...props.modelValue]
    next.splice(sectionIndex + 1, 0, clone)
    update(next)
    toast.success(`Section "${original.name}" berhasil diduplikasi.`)
}

function addComponent(sectionIndex) {
    patchSection(sectionIndex, {
        components: [...(props.modelValue[sectionIndex].components ?? []), createComponent(selectedType.value)],
    })
}

function patchComponent(sectionIndex, componentIndex, patch) {
    patchSection(sectionIndex, {
        components: props.modelValue[sectionIndex].components.map((component, index) => (
            index === componentIndex ? { ...component, ...patch } : component
        )),
    })
}

function removeComponent(sectionIndex, componentIndex) {
    patchSection(sectionIndex, {
        components: props.modelValue[sectionIndex].components.filter((_, index) => index !== componentIndex),
    })
}

function moveComponent(sectionIndex, componentIndex, direction) {
    const components = [...props.modelValue[sectionIndex].components]
    const swapIndex = componentIndex + direction
    ;[components[componentIndex], components[swapIndex]] = [components[swapIndex], components[componentIndex]]
    patchSection(sectionIndex, { components })
}

function duplicateComponent(sectionIndex, componentIndex) {
    const original = props.modelValue[sectionIndex].components[componentIndex]
    const clone = JSON.parse(JSON.stringify(original))
    const components = [...props.modelValue[sectionIndex].components]
    components.splice(componentIndex + 1, 0, clone)
    patchSection(sectionIndex, { components })
    const label = componentDefinitions.find(d => d.type === original.type)?.label ?? original.type
    toast.success(`Komponen "${label}" berhasil diduplikasi.`)
}
</script>

<template>
    <section class="card card--panel">
        <div class="builder-panel__header">
            <h2 class="section-title">Struktur Builder</h2>
            <div class="builder-panel__actions">
                <button class="button button--ghost" type="button" @click="collapseAll">Tutup Semua</button>
                <button class="button button--ghost" type="button" @click="expandAll">Buka Semua</button>
                <button class="button button--primary" type="button" @click="addSection">Tambah Section</button>
            </div>
        </div>

        <div v-if="modelValue.length === 0" class="preview-empty">
            Belum ada section. Klik "Tambah Section" untuk memulai.
        </div>

        <div class="builder-stack">
            <article v-for="(section, sectionIndex) in modelValue" :key="`section-${sectionIndex}`" class="builder-node">
                <div class="builder-node__header" @click="toggleSectionCollapse(sectionIndex)">
                    <strong>
                        <span class="builder-node__chevron">{{ isSectionCollapsed(sectionIndex) ? '▶' : '▼' }}</span>
                        Section {{ sectionIndex + 1 }}: {{ section.name }}
                    </strong>
                    <div class="builder-node__actions" @click.stop>
                        <button class="button button--ghost" type="button" :disabled="sectionIndex === 0" @click="moveSection(sectionIndex, -1)">Naik</button>
                        <button class="button button--ghost" type="button" :disabled="sectionIndex === modelValue.length - 1" @click="moveSection(sectionIndex, 1)">Turun</button>
                        <button class="button button--ghost" type="button" @click="duplicateSection(sectionIndex)">Duplikasi</button>
                        <button class="button button--ghost-danger" type="button" @click="removeSection(sectionIndex)">Hapus</button>
                    </div>
                </div>

                <div v-show="!isSectionCollapsed(sectionIndex)" class="field-grid">
                    <div class="field-grid field-grid--two">
                        <label class="field">
                            <span class="field__label">Nama Section</span>
                            <input class="field__control" :value="section.name" @input="patchSection(sectionIndex, { name: $event.target.value })">
                        </label>

                        <label class="field">
                            <span class="field__label">Mode Baris</span>
                            <select class="field__control" :value="section.row_mode" @change="patchSection(sectionIndex, { row_mode: $event.target.value })">
                                <option value="auto">Auto</option>
                                <option value="dense">Padat</option>
                                <option value="stack">Stack</option>
                            </select>
                        </label>
                    </div>

                    <StyleControls
                        :model-value="section.styles"
                        title="Style Section"
                        @update:model-value="patchSection(sectionIndex, { styles: $event })"
                    />

                    <div class="builder-node__subheader">
                        <span class="field__label">Komponen ({{ section.components?.length ?? 0 }})</span>
                        <div class="builder-node__component-adder">
                            <select v-model="selectedType" class="field__control">
                                <option v-for="definition in componentDefinitions" :key="definition.type" :value="definition.type">{{ definition.label }}</option>
                            </select>
                            <button class="button button--ghost" type="button" @click="addComponent(sectionIndex)">Tambah Komponen</button>
                        </div>
                    </div>

                    <article v-for="(component, componentIndex) in section.components" :key="`component-${componentIndex}`" class="builder-component">
                        <div class="builder-node__header" @click="toggleComponentCollapse(sectionIndex, componentIndex)">
                            <strong>
                                <span class="builder-node__chevron">{{ isComponentCollapsed(sectionIndex, componentIndex) ? '▶' : '▼' }}</span>
                                {{ componentDefinitions.find(definition => definition.type === component.type)?.label ?? component.type }}
                            </strong>
                            <div class="builder-node__actions" @click.stop>
                                <button class="button button--ghost" type="button" :disabled="componentIndex === 0" @click="moveComponent(sectionIndex, componentIndex, -1)">Naik</button>
                                <button class="button button--ghost" type="button" :disabled="componentIndex === section.components.length - 1" @click="moveComponent(sectionIndex, componentIndex, 1)">Turun</button>
                                <button class="button button--ghost" type="button" @click="duplicateComponent(sectionIndex, componentIndex)">Duplikasi</button>
                                <button class="button button--ghost-danger" type="button" @click="removeComponent(sectionIndex, componentIndex)">Hapus</button>
                            </div>
                        </div>

                        <div v-show="!isComponentCollapsed(sectionIndex, componentIndex)">
                            <label class="field">
                                <span class="field__label">Tipe Komponen</span>
                                <select
                                    class="field__control"
                                    :value="component.type"
                                    @change="patchComponent(sectionIndex, componentIndex, { type: $event.target.value, data: createComponent($event.target.value).data })"
                                >
                                    <option v-for="definition in componentDefinitions" :key="definition.type" :value="definition.type">{{ definition.label }}</option>
                                </select>
                            </label>

                            <div class="field-grid field-grid--three">
                                <label class="field"><span class="field__label">Span Desktop</span><input class="field__control" type="number" min="1" max="12" :value="component.spans?.desktop ?? 12" @input="patchComponent(sectionIndex, componentIndex, { spans: { ...component.spans, desktop: $event.target.valueAsNumber } })"></label>
                                <label class="field"><span class="field__label">Span Tablet</span><input class="field__control" type="number" min="1" max="12" :value="component.spans?.tablet ?? 12" @input="patchComponent(sectionIndex, componentIndex, { spans: { ...component.spans, tablet: $event.target.valueAsNumber } })"></label>
                                <label class="field"><span class="field__label">Span Mobile</span><input class="field__control" type="number" min="1" max="12" :value="component.spans?.mobile ?? 12" @input="patchComponent(sectionIndex, componentIndex, { spans: { ...component.spans, mobile: $event.target.valueAsNumber } })"></label>
                            </div>

                            <ComponentDataFields
                                :type="component.type"
                                :model-value="component.data"
                                :page-options="pageOptions"
                                @update:model-value="patchComponent(sectionIndex, componentIndex, { data: $event })"
                            />

                            <StyleControls
                                :model-value="component.styles"
                                title="Style Komponen"
                                @update:model-value="patchComponent(sectionIndex, componentIndex, { styles: $event })"
                            />
                        </div>
                    </article>
                </div>
            </article>
        </div>
    </section>
</template>

<style scoped>
.builder-panel__header,
.builder-node__header,
.builder-node__subheader {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    align-items: center;
}

.builder-panel__header .section-title {
    margin-bottom: 0;
}

.builder-panel__actions {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.builder-node__header {
    cursor: pointer;
    user-select: none;
    padding: 0.35rem 0;
    border-radius: 0.75rem;
    transition: background 0.15s ease;
}

.builder-node__header:hover {
    background: color-mix(in srgb, var(--ui-bg) 60%, transparent);
}

.builder-node__chevron {
    display: inline-block;
    width: 1rem;
    font-size: 0.7rem;
    text-align: center;
    color: var(--ui-muted);
    transition: transform 0.2s ease;
}

.builder-stack,
.builder-node,
.builder-component {
    display: grid;
    gap: 1rem;
}

.builder-node,
.builder-component {
    padding: 1rem;
    border: 1px solid var(--ui-border);
    border-radius: 1rem;
    background: white;
}

.builder-component {
    background: color-mix(in srgb, white 97%, var(--ui-bg));
}

.builder-node__actions,
.builder-node__component-adder {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    flex-wrap: wrap;
}

.builder-node__component-adder {
    width: 100%;
    justify-content: flex-end;
}

.builder-node__component-adder .field__control {
    min-width: 220px;
}

.field-grid--three {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}
</style>
