<script setup>
import { createDataEntry, createDataField } from '@/cmsBuilder'

const props = defineProps({
    schema: {
        type: Array,
        required: true,
    },
    entries: {
        type: Array,
        required: true,
    },
    query: {
        type: Object,
        required: true,
    },
})

const emit = defineEmits(['update:schema', 'update:entries', 'update:query'])

function parseCsvLine(line) {
    const result = []
    let current = ''
    let inQuotes = false

    for (let index = 0; index < line.length; index += 1) {
        const char = line[index]
        const next = line[index + 1]

        if (char === '"' && inQuotes && next === '"') {
            current += '"'
            index += 1
            continue
        }

        if (char === '"') {
            inQuotes = !inQuotes
            continue
        }

        if (char === ',' && !inQuotes) {
            result.push(current.trim())
            current = ''
            continue
        }

        current += char
    }

    result.push(current.trim())
    return result
}

function addField() {
    emit('update:schema', [...props.schema, createDataField(props.schema.length)])
}

function patchField(index, patch) {
    emit('update:schema', props.schema.map((field, current) => (current === index ? { ...field, ...patch } : field)))
}

function removeField(index) {
    emit('update:schema', props.schema.filter((_, current) => current !== index))
}

function addEntry() {
    emit('update:entries', [...props.entries, createDataEntry(props.schema)])
}

function patchEntry(index, field, value) {
    emit('update:entries', props.entries.map((entry, current) => (
        current === index ? { ...entry, [field]: value } : entry
    )))
}

function removeEntry(index) {
    emit('update:entries', props.entries.filter((_, current) => current !== index))
}

function addFilter() {
    emit('update:query', {
        ...props.query,
        filters: [...(props.query.filters ?? []), { field: '', operator: 'equals', value: '' }],
    })
}

function patchFilter(index, patch) {
    emit('update:query', {
        ...props.query,
        filters: (props.query.filters ?? []).map((filter, current) => current === index ? { ...filter, ...patch } : filter),
    })
}

function removeFilter(index) {
    emit('update:query', {
        ...props.query,
        filters: (props.query.filters ?? []).filter((_, current) => current !== index),
    })
}

async function importCsv(event) {
    const file = event.target.files?.[0]
    if (!file) {
        return
    }

    const text = await file.text()
    const lines = text.split(/\r?\n/).filter((line) => line.trim() !== '')

    if (lines.length < 2) {
        return
    }

    const headers = parseCsvLine(lines[0])
    const nextSchema = props.schema.length > 0
        ? props.schema
        : headers.map((header, index) => ({
            ...createDataField(index),
            name: header.trim().toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '') || `field_${index + 1}`,
            label: header.trim() || `Kolom ${index + 1}`,
            type: 'text',
        }))

    if (props.schema.length === 0) {
        emit('update:schema', nextSchema)
    }

    const rows = lines.slice(1).map((line) => {
        const values = parseCsvLine(line)

        return Object.fromEntries(nextSchema.map((field, index) => [
            field.name,
            values[index] ?? '',
        ]))
    })

    emit('update:entries', rows)
    event.target.value = ''
}
</script>

<template>
    <section class="card card--panel data-editor">
        <div class="builder-panel__header">
            <h2 class="section-title">Halaman Data</h2>
        </div>

        <div class="data-editor__block">
            <div class="builder-node__subheader">
                <h3 class="section-title">Builder Skema</h3>
                <button class="button button--ghost" type="button" @click="addField">Tambah Kolom</button>
            </div>

            <article v-for="(field, index) in schema" :key="`field-${index}`" class="builder-subnode">
                <div class="field-grid field-grid--three">
                    <label class="field"><span class="field__label">Nama</span><input class="field__control" :value="field.name" @input="patchField(index, { name: $event.target.value })"></label>
                    <label class="field"><span class="field__label">Label</span><input class="field__control" :value="field.label" @input="patchField(index, { label: $event.target.value })"></label>
                    <label class="field"><span class="field__label">Tipe</span><select class="field__control" :value="field.type" @change="patchField(index, { type: $event.target.value })"><option value="text">Teks</option><option value="number">Angka</option><option value="date">Tanggal</option><option value="boolean">Boolean</option></select></label>
                </div>
                <button class="button button--ghost-danger" type="button" @click="removeField(index)">Hapus Kolom</button>
            </article>
        </div>

        <div class="data-editor__block">
            <div class="builder-node__subheader">
                <h3 class="section-title">Entri Data</h3>
                <div class="data-editor__actions">
                    <label class="button button--ghost data-editor__import">
                        Import CSV
                        <input type="file" accept=".csv,text/csv" @change="importCsv">
                    </label>
                    <button class="button button--ghost" type="button" @click="addEntry">Tambah Baris</button>
                </div>
            </div>

            <article v-for="(entry, index) in entries" :key="`entry-${index}`" class="builder-subnode">
                <div class="field-grid field-grid--two">
                    <label v-for="field in schema" :key="field.name" class="field">
                        <span class="field__label">{{ field.label }}</span>
                        <input
                            v-if="field.type !== 'boolean'"
                            class="field__control"
                            :type="field.type === 'number' ? 'number' : field.type === 'date' ? 'date' : 'text'"
                            :value="entry[field.name]"
                            @input="patchEntry(index, field.name, field.type === 'number' ? Number($event.target.value) : $event.target.value)"
                        >
                        <select
                            v-else
                            class="field__control"
                            :value="String(entry[field.name])"
                            @change="patchEntry(index, field.name, $event.target.value === 'true')"
                        >
                            <option value="true">Ya</option>
                            <option value="false">Tidak</option>
                        </select>
                    </label>
                </div>
                <button class="button button--ghost-danger" type="button" @click="removeEntry(index)">Hapus Baris</button>
            </article>
        </div>

        <div class="data-editor__block">
            <div class="builder-node__subheader">
                <h3 class="section-title">Query Sederhana</h3>
                <button class="button button--ghost" type="button" @click="addFilter">Tambah Filter</button>
            </div>

            <div class="field-grid field-grid--three">
                <label class="field"><span class="field__label">Urutkan Berdasarkan</span><select class="field__control" :value="query.sort_field" @change="$emit('update:query', { ...query, sort_field: $event.target.value || null })"><option value="">-- Tidak ada --</option><option v-for="field in schema" :key="field.name" :value="field.name">{{ field.label }}</option></select></label>
                <label class="field"><span class="field__label">Arah Urutan</span><select class="field__control" :value="query.sort_direction" @change="$emit('update:query', { ...query, sort_direction: $event.target.value })"><option value="asc">ASC</option><option value="desc">DESC</option></select></label>
                <label class="field"><span class="field__label">Limit</span><input class="field__control" type="number" :value="query.limit" @input="$emit('update:query', { ...query, limit: $event.target.valueAsNumber || null })"></label>
            </div>

            <article v-for="(filter, index) in query.filters ?? []" :key="`filter-${index}`" class="builder-subnode">
                <div class="field-grid field-grid--three">
                    <label class="field"><span class="field__label">Kolom</span><select class="field__control" :value="filter.field" @change="patchFilter(index, { field: $event.target.value })"><option value="">-- Pilih --</option><option v-for="field in schema" :key="field.name" :value="field.name">{{ field.label }}</option></select></label>
                    <label class="field"><span class="field__label">Operator</span><select class="field__control" :value="filter.operator" @change="patchFilter(index, { operator: $event.target.value })"><option value="equals">Sama Dengan</option><option value="contains">Mengandung</option><option value="gt">Lebih Besar</option><option value="lt">Lebih Kecil</option></select></label>
                    <label class="field"><span class="field__label">Nilai</span><input class="field__control" :value="filter.value" @input="patchFilter(index, { value: $event.target.value })"></label>
                </div>
                <button class="button button--ghost-danger" type="button" @click="removeFilter(index)">Hapus Filter</button>
            </article>
        </div>
    </section>
</template>

<style scoped>
.data-editor,
.data-editor__block {
    display: grid;
    gap: 1rem;
}

.data-editor__actions {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.builder-panel__header,
.builder-node__subheader {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    align-items: center;
}

.field-grid--three {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.data-editor__import {
    position: relative;
    overflow: hidden;
}

.data-editor__import input {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
}
</style>
