<script setup>
import ChartSourcePreview from '@/Components/Cms/ChartSourcePreview.vue'
import RichTextEditor from '@/Components/Cms/RichTextEditor.vue'

const props = defineProps({
    type: {
        type: String,
        required: true,
    },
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

function update(field, value) {
    emit('update:modelValue', {
        ...props.modelValue,
        [field]: value,
    })
}

function updateImage(index, field, value) {
    const images = [...(props.modelValue.images ?? [])]
    images[index] = {
        ...images[index],
        [field]: value,
    }
    update('images', images)
}

function addImage() {
    update('images', [...(props.modelValue.images ?? []), { url: '', caption: '' }])
}

function removeImage(index) {
    update('images', (props.modelValue.images ?? []).filter((_, current) => current !== index))
}
</script>

<template>
    <div class="field-grid">
        <template v-if="type === 'hero_banner'">
            <label class="field"><span class="field__label">Judul</span><input class="field__control" :value="modelValue.title" @input="update('title', $event.target.value)"></label>
            <label class="field"><span class="field__label">Subjudul</span><textarea class="field__control field__control--textarea" :value="modelValue.subtitle" @input="update('subtitle', $event.target.value)" /></label>
            <div class="field-grid field-grid--two">
                <label class="field"><span class="field__label">Latar Belakang</span><select class="field__control" :value="modelValue.background_mode" @change="update('background_mode', $event.target.value)"><option value="image">Gambar</option><option value="color">Warna</option><option value="gradient">Gradient</option></select></label>
                <label class="field"><span class="field__label">Perataan</span><select class="field__control" :value="modelValue.alignment" @change="update('alignment', $event.target.value)"><option value="left">Kiri</option><option value="center">Tengah</option><option value="right">Kanan</option></select></label>
            </div>
            <label v-if="modelValue.background_mode === 'image'" class="field"><span class="field__label">Gambar Latar</span><input class="field__control" :value="modelValue.background_image" @input="update('background_image', $event.target.value)"></label>
            <label v-if="modelValue.background_mode === 'color'" class="field"><span class="field__label">Warna Latar</span><input class="field__control" type="color" :value="modelValue.background_color" @input="update('background_color', $event.target.value)"></label>
            <div v-if="modelValue.background_mode === 'gradient'" class="field-grid field-grid--two">
                <label class="field"><span class="field__label">Gradient Dari</span><input class="field__control" type="color" :value="modelValue.background_gradient_from" @input="update('background_gradient_from', $event.target.value)"></label>
                <label class="field"><span class="field__label">Gradient Ke</span><input class="field__control" type="color" :value="modelValue.background_gradient_to" @input="update('background_gradient_to', $event.target.value)"></label>
            </div>
            <label class="field"><span class="field__label">Opacity Overlay</span><input class="field__control" type="number" step="0.05" min="0" max="1" :value="modelValue.overlay_opacity" @input="update('overlay_opacity', Number($event.target.value))"></label>
            <div class="field-grid field-grid--two">
                <label class="field"><span class="field__label">Teks CTA</span><input class="field__control" :value="modelValue.cta_text" @input="update('cta_text', $event.target.value)"></label>
                <label class="field"><span class="field__label">URL CTA</span><input class="field__control" :value="modelValue.cta_url" @input="update('cta_url', $event.target.value)"></label>
            </div>
        </template>

        <template v-else-if="type === 'text_block'">
            <div class="field-grid field-grid--two">
                <label class="field"><span class="field__label">Judul</span><input class="field__control" :value="modelValue.heading_text" @input="update('heading_text', $event.target.value)"></label>
                <label class="field"><span class="field__label">Level</span><select class="field__control" :value="modelValue.heading_level" @change="update('heading_level', $event.target.value)"><option v-for="tag in ['h1','h2','h3','h4','h5','h6']" :key="tag" :value="tag">{{ tag.toUpperCase() }}</option></select></label>
            </div>
            <div class="field">
                <span class="field__label">Teks Kaya</span>
                <RichTextEditor :model-value="modelValue.body" @update:model-value="update('body', $event)" />
            </div>
            <label class="field"><span class="field__label">Perataan</span><select class="field__control" :value="modelValue.align" @change="update('align', $event.target.value)"><option value="left">Kiri</option><option value="center">Tengah</option><option value="right">Kanan</option></select></label>
        </template>

        <template v-else-if="type === 'image_showcase'">
            <div class="field-grid field-grid--two">
                <label class="field"><span class="field__label">Judul</span><input class="field__control" :value="modelValue.title" @input="update('title', $event.target.value)"></label>
                <label class="field"><span class="field__label">Mode</span><select class="field__control" :value="modelValue.display_mode" @change="update('display_mode', $event.target.value)"><option value="single">Tunggal</option><option value="grid">Grid</option><option value="carousel">Carousel</option></select></label>
            </div>
            <div class="field-grid">
                <div v-for="(image, index) in modelValue.images" :key="index" class="field-grid field-grid--two">
                    <input class="field__control" placeholder="URL gambar" :value="image.url" @input="updateImage(index, 'url', $event.target.value)">
                    <input class="field__control" placeholder="Caption" :value="image.caption" @input="updateImage(index, 'caption', $event.target.value)">
                </div>
                <div class="field-grid field-grid--two">
                    <button class="button button--ghost" type="button" @click="addImage">Tambah gambar</button>
                    <button class="button button--ghost-danger" type="button" @click="removeImage((modelValue.images?.length ?? 1) - 1)">Hapus gambar terakhir</button>
                </div>
            </div>
        </template>

        <template v-else-if="type === 'video_embed'">
            <div class="field-grid field-grid--two">
                <label class="field"><span class="field__label">Judul</span><input class="field__control" :value="modelValue.title" @input="update('title', $event.target.value)"></label>
                <label class="field"><span class="field__label">Sumber</span><select class="field__control" :value="modelValue.source_type" @change="update('source_type', $event.target.value)"><option value="youtube">YouTube</option><option value="local">Lokal</option></select></label>
            </div>
            <label class="field"><span class="field__label">URL Video</span><input class="field__control" :value="modelValue.video_url" @input="update('video_url', $event.target.value)"></label>
            <div class="field-grid field-grid--two">
                <label class="field"><span class="field__label">Rasio Aspek</span><select class="field__control" :value="modelValue.aspect_ratio" @change="update('aspect_ratio', $event.target.value)"><option value="16:9">16:9</option><option value="4:3">4:3</option><option value="1:1">1:1</option></select></label>
                <label class="field"><span class="field__label">Deskripsi</span><input class="field__control" :value="modelValue.description" @input="update('description', $event.target.value)"></label>
            </div>
        </template>

        <template v-else-if="type === 'card'">
            <label class="field"><span class="field__label">Gambar</span><input class="field__control" :value="modelValue.image" @input="update('image', $event.target.value)"></label>
            <label class="field"><span class="field__label">Judul</span><input class="field__control" :value="modelValue.title" @input="update('title', $event.target.value)"></label>
            <label class="field"><span class="field__label">Deskripsi</span><textarea class="field__control field__control--textarea" :value="modelValue.description" @input="update('description', $event.target.value)" /></label>
            <div class="field-grid field-grid--two">
                <label class="field"><span class="field__label">Teks Tombol</span><input class="field__control" :value="modelValue.button_text" @input="update('button_text', $event.target.value)"></label>
                <label class="field"><span class="field__label">Button URL</span><input class="field__control" :value="modelValue.button_url" @input="update('button_url', $event.target.value)"></label>
            </div>
            <label class="field"><span class="field__label">Efek Hover</span><select class="field__control" :value="modelValue.hover_effect" @change="update('hover_effect', $event.target.value)"><option value="lift">Lift</option><option value="glow">Glow</option><option value="border">Border</option></select></label>
        </template>

        <template v-else-if="type === 'dashboard_chart'">
            <label class="field"><span class="field__label">Judul</span><input class="field__control" :value="modelValue.title" @input="update('title', $event.target.value)"></label>
            <label class="field"><span class="field__label">Ringkasan</span><textarea class="field__control field__control--textarea" :value="modelValue.summary" @input="update('summary', $event.target.value)" /></label>
            <div class="field-grid field-grid--two">
                <label class="field"><span class="field__label">Tipe Grafik</span><select class="field__control" :value="modelValue.chart_type" @change="update('chart_type', $event.target.value)"><option value="bar">Bar</option><option value="line">Line</option><option value="pie">Pie</option></select></label>
                <label class="field"><span class="field__label">Sumber Data</span><select class="field__control" :value="modelValue.source_type" @change="update('source_type', $event.target.value)"><option value="internal">Internal</option><option value="external">API Eksternal</option></select></label>
            </div>
            <label v-if="modelValue.source_type === 'internal'" class="field"><span class="field__label">Halaman Data</span><select class="field__control" :value="modelValue.internal_page_slug" @change="update('internal_page_slug', $event.target.value)"><option value="">-- Pilih halaman data --</option><option v-for="page in pageOptions.filter(page => page.page_type === 'data')" :key="page.slug" :value="page.slug">{{ page.title }} ({{ page.slug }})</option></select></label>
            <div v-else class="field-grid field-grid--two">
                <label class="field"><span class="field__label">Endpoint URL</span><input class="field__control" :value="modelValue.api_url" @input="update('api_url', $event.target.value)"></label>
                <label class="field"><span class="field__label">Root JSON</span><input class="field__control" :value="modelValue.json_root" @input="update('json_root', $event.target.value)" placeholder="data.items"></label>
            </div>
            <ChartSourcePreview :model-value="modelValue" :page-options="pageOptions" @update:model-value="$emit('update:modelValue', $event)" />
            <label class="field"><span class="field__label">Warna Aksen</span><input class="field__control" type="color" :value="modelValue.accent_color" @input="update('accent_color', $event.target.value)"></label>
        </template>
    </div>
</template>
