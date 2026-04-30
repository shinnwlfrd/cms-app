<script setup>
import { computed, watch } from 'vue'

const props = defineProps({
    modelValue: {
        type: Object,
        default: () => ({}),
    },
    pages: {
        type: Array,
        default: () => [],
    },
})

const emit = defineEmits(['update:modelValue'])

const defaults = {
    brand_text: 'CMS App',
    brand_url: '/admin/pages',
    items: [],
    design: {
        variant: 'glass',
        accent_color: '#2563eb',
        container_width: 1120,
        padding_x: 24,
        padding_y: 14,
        border_radius: 20,
        idle: {
            background_color: '#ffffff',
            text_color: '#111827',
            border_color: '#d7e3f0',
            shadow_opacity: 12,
        },
        scroll: {
            background_color: '#ffffff',
            text_color: '#111827',
            border_color: '#cbd5e1',
            shadow_opacity: 18,
        },
        dropdown_background_color: '#ffffff',
        dropdown_text_color: '#111827',
    },
}

const normalizedNavbar = computed(() => ({
    brand_text: props.modelValue.brand_text ?? defaults.brand_text,
    brand_url: props.modelValue.brand_url ?? defaults.brand_url,
    items: Array.isArray(props.modelValue.items) ? props.modelValue.items.map(normalizeItem) : [],
    design: (() => {
        const design = props.modelValue.design ?? {}

        return {
            ...defaults.design,
            ...design,
            idle: {
                ...defaults.design.idle,
                background_color: design.idle?.background_color ?? design.background_color ?? defaults.design.idle.background_color,
                text_color: design.idle?.text_color ?? design.text_color ?? defaults.design.idle.text_color,
                border_color: design.idle?.border_color ?? design.border_color ?? defaults.design.idle.border_color,
                shadow_opacity: design.idle?.shadow_opacity ?? design.shadow_opacity ?? defaults.design.idle.shadow_opacity,
            },
            scroll: {
                ...defaults.design.scroll,
                background_color: design.scroll?.background_color ?? design.background_color ?? defaults.design.scroll.background_color,
                text_color: design.scroll?.text_color ?? design.text_color ?? defaults.design.scroll.text_color,
                border_color: design.scroll?.border_color ?? design.border_color ?? defaults.design.scroll.border_color,
                shadow_opacity: design.scroll?.shadow_opacity ?? defaults.design.scroll.shadow_opacity,
            },
        }
    })(),
}))

const pageOptions = computed(() => props.pages.map((page) => ({
    label: `${page.title} (${page.slug})${page.status ? ` - ${page.status}` : ''}`,
    value: page.slug,
    title: page.title,
})))

watch(
    normalizedNavbar,
    (value) => {
        if (JSON.stringify(value) !== JSON.stringify(props.modelValue)) {
            emit('update:modelValue', value)
        }
    },
    { deep: true, immediate: true }
)

function normalizeItem(item) {
    return {
        label: item?.label ?? '',
        page_slug: item?.page_slug ?? '',
        children: Array.isArray(item?.children) ? item.children.map((child) => ({
            label: child?.label ?? '',
            page_slug: child?.page_slug ?? '',
        })) : [],
    }
}

function patchNavbar(patch) {
    emit('update:modelValue', {
        ...normalizedNavbar.value,
        ...patch,
    })
}

function patchDesign(field, value) {
    patchNavbar({
        design: {
            ...normalizedNavbar.value.design,
            [field]: value,
        },
    })
}

function patchDesignState(state, field, value) {
    patchNavbar({
        design: {
            ...normalizedNavbar.value.design,
            [state]: {
                ...(normalizedNavbar.value.design[state] ?? {}),
                [field]: value,
            },
        },
    })
}

function patchItem(index, patch) {
    const items = normalizedNavbar.value.items.map((item, itemIndex) => (
        itemIndex === index ? { ...item, ...patch } : item
    ))

    patchNavbar({ items })
}

function patchChild(itemIndex, childIndex, patch) {
    const items = normalizedNavbar.value.items.map((item, currentItemIndex) => {
        if (currentItemIndex !== itemIndex) {
            return item
        }

        return {
            ...item,
            children: item.children.map((child, currentChildIndex) => (
                currentChildIndex === childIndex ? { ...child, ...patch } : child
            )),
        }
    })

    patchNavbar({ items })
}

function addItem() {
    patchNavbar({
        items: [
            ...normalizedNavbar.value.items,
            { label: 'Menu baru', page_slug: '', children: [] },
        ],
    })
}

function removeItem(index) {
    patchNavbar({
        items: normalizedNavbar.value.items.filter((_, itemIndex) => itemIndex !== index),
    })
}

function addChild(index) {
    patchItem(index, {
        children: [
            ...normalizedNavbar.value.items[index].children,
            { label: 'Sub menu baru', page_slug: '' },
        ],
    })
}

function removeChild(itemIndex, childIndex) {
    patchItem(itemIndex, {
        children: normalizedNavbar.value.items[itemIndex].children.filter((_, currentChildIndex) => currentChildIndex !== childIndex),
    })
}

function syncLabelFromPage(index, slug) {
    const selectedPage = pageOptions.value.find((page) => page.value === slug)
    const currentItem = normalizedNavbar.value.items[index]

    patchItem(index, {
        page_slug: slug,
        label: currentItem.label?.trim() ? currentItem.label : (selectedPage?.title ?? currentItem.label),
    })
}

function syncChildLabelFromPage(itemIndex, childIndex, slug) {
    const selectedPage = pageOptions.value.find((page) => page.value === slug)
    const child = normalizedNavbar.value.items[itemIndex].children[childIndex]

    patchChild(itemIndex, childIndex, {
        page_slug: slug,
        label: child.label?.trim() ? child.label : (selectedPage?.title ?? child.label),
    })
}
</script>

<template>
    <div class="navbar-settings">
        <div class="field-grid">
            <div class="field-grid field-grid--two">
                <label class="field">
                    <span class="field__label">Nama brand</span>
                    <input
                        class="field__control"
                        type="text"
                        :value="normalizedNavbar.brand_text"
                        @input="patchNavbar({ brand_text: $event.target.value })"
                    >
                </label>

                <label class="field">
                    <span class="field__label">URL brand</span>
                    <input
                        class="field__control"
                        type="text"
                        :value="normalizedNavbar.brand_url"
                        @input="patchNavbar({ brand_url: $event.target.value })"
                    >
                </label>
            </div>

            <div class="field-grid field-grid--two">
                <label class="field">
                    <span class="field__label">Varian navbar</span>
                    <select class="field__control" :value="normalizedNavbar.design.variant" @change="patchDesign('variant', $event.target.value)">
                        <option value="solid">Solid</option>
                        <option value="glass">Glass</option>
                        <option value="outline">Outline</option>
                    </select>
                </label>

                <label class="field">
                    <span class="field__label">Lebar container</span>
                    <input
                        class="field__control"
                        type="number"
                        min="720"
                        max="1600"
                        :value="normalizedNavbar.design.container_width"
                        @input="patchDesign('container_width', $event.target.valueAsNumber)"
                    >
                </label>
            </div>

            <div class="field-grid field-grid--two">
                <label class="field">
                    <span class="field__label">Padding horizontal</span>
                    <input
                        class="field__control"
                        type="number"
                        min="0"
                        max="80"
                        :value="normalizedNavbar.design.padding_x"
                        @input="patchDesign('padding_x', $event.target.valueAsNumber)"
                    >
                </label>

                <label class="field">
                    <span class="field__label">Padding vertikal</span>
                    <input
                        class="field__control"
                        type="number"
                        min="0"
                        max="48"
                        :value="normalizedNavbar.design.padding_y"
                        @input="patchDesign('padding_y', $event.target.valueAsNumber)"
                    >
                </label>
            </div>

            <div class="field-grid field-grid--two">
                <label class="field">
                    <span class="field__label">Radius</span>
                    <input
                        class="field__control"
                        type="number"
                        min="0"
                        max="48"
                        :value="normalizedNavbar.design.border_radius"
                        @input="patchDesign('border_radius', $event.target.valueAsNumber)"
                    >
                </label>

                <label class="field">
                    <span class="field__label">Opacity shadow</span>
                    <input
                        class="field__control"
                        type="number"
                        min="0"
                        max="40"
                        :value="normalizedNavbar.design.shadow_opacity"
                        @input="patchDesign('shadow_opacity', $event.target.valueAsNumber)"
                    >
                </label>
            </div>

            <div class="field-grid field-grid--two">
                <label class="field">
                    <span class="field__label">Warna aksen hover</span>
                    <div class="color-row">
                        <input class="color-row__picker" type="color" :value="normalizedNavbar.design.accent_color" @input="patchDesign('accent_color', $event.target.value)">
                        <input class="field__control" type="text" :value="normalizedNavbar.design.accent_color" @input="patchDesign('accent_color', $event.target.value)">
                    </div>
                </label>

                <label class="field">
                    <span class="field__label">Warna border</span>
                    <div class="color-row">
                        <input class="color-row__picker" type="color" :value="normalizedNavbar.design.border_color" @input="patchDesign('border_color', $event.target.value)">
                        <input class="field__control" type="text" :value="normalizedNavbar.design.border_color" @input="patchDesign('border_color', $event.target.value)">
                    </div>
                </label>
            </div>

            <div class="field-grid field-grid--two">
                <label class="field">
                    <span class="field__label">Background dropdown</span>
                    <div class="color-row">
                        <input class="color-row__picker" type="color" :value="normalizedNavbar.design.dropdown_background_color" @input="patchDesign('dropdown_background_color', $event.target.value)">
                        <input class="field__control" type="text" :value="normalizedNavbar.design.dropdown_background_color" @input="patchDesign('dropdown_background_color', $event.target.value)">
                    </div>
                </label>

                <label class="field">
                    <span class="field__label">Teks dropdown</span>
                    <div class="color-row">
                        <input class="color-row__picker" type="color" :value="normalizedNavbar.design.dropdown_text_color" @input="patchDesign('dropdown_text_color', $event.target.value)">
                        <input class="field__control" type="text" :value="normalizedNavbar.design.dropdown_text_color" @input="patchDesign('dropdown_text_color', $event.target.value)">
                    </div>
                </label>
            </div>

            <div class="navbar-settings__state">
                <h3 class="section-title">State Idle</h3>
                <div class="field-grid field-grid--two">
                    <label class="field">
                        <span class="field__label">Warna background</span>
                        <div class="color-row">
                            <input class="color-row__picker" type="color" :value="normalizedNavbar.design.idle.background_color" @input="patchDesignState('idle', 'background_color', $event.target.value)">
                            <input class="field__control" type="text" :value="normalizedNavbar.design.idle.background_color" @input="patchDesignState('idle', 'background_color', $event.target.value)">
                        </div>
                    </label>

                    <label class="field">
                        <span class="field__label">Warna teks</span>
                        <div class="color-row">
                            <input class="color-row__picker" type="color" :value="normalizedNavbar.design.idle.text_color" @input="patchDesignState('idle', 'text_color', $event.target.value)">
                            <input class="field__control" type="text" :value="normalizedNavbar.design.idle.text_color" @input="patchDesignState('idle', 'text_color', $event.target.value)">
                        </div>
                    </label>
                </div>

                <div class="field-grid field-grid--two">
                    <label class="field">
                        <span class="field__label">Warna border</span>
                        <div class="color-row">
                            <input class="color-row__picker" type="color" :value="normalizedNavbar.design.idle.border_color" @input="patchDesignState('idle', 'border_color', $event.target.value)">
                            <input class="field__control" type="text" :value="normalizedNavbar.design.idle.border_color" @input="patchDesignState('idle', 'border_color', $event.target.value)">
                        </div>
                    </label>

                    <label class="field">
                        <span class="field__label">Opacity shadow</span>
                        <input class="field__control" type="number" min="0" max="40" :value="normalizedNavbar.design.idle.shadow_opacity" @input="patchDesignState('idle', 'shadow_opacity', $event.target.valueAsNumber)">
                    </label>
                </div>
            </div>

            <div class="navbar-settings__state">
                <h3 class="section-title">State Scroll</h3>
                <div class="field-grid field-grid--two">
                    <label class="field">
                        <span class="field__label">Warna background</span>
                        <div class="color-row">
                            <input class="color-row__picker" type="color" :value="normalizedNavbar.design.scroll.background_color" @input="patchDesignState('scroll', 'background_color', $event.target.value)">
                            <input class="field__control" type="text" :value="normalizedNavbar.design.scroll.background_color" @input="patchDesignState('scroll', 'background_color', $event.target.value)">
                        </div>
                    </label>

                    <label class="field">
                        <span class="field__label">Warna teks</span>
                        <div class="color-row">
                            <input class="color-row__picker" type="color" :value="normalizedNavbar.design.scroll.text_color" @input="patchDesignState('scroll', 'text_color', $event.target.value)">
                            <input class="field__control" type="text" :value="normalizedNavbar.design.scroll.text_color" @input="patchDesignState('scroll', 'text_color', $event.target.value)">
                        </div>
                    </label>
                </div>

                <div class="field-grid field-grid--two">
                    <label class="field">
                        <span class="field__label">Warna border</span>
                        <div class="color-row">
                            <input class="color-row__picker" type="color" :value="normalizedNavbar.design.scroll.border_color" @input="patchDesignState('scroll', 'border_color', $event.target.value)">
                            <input class="field__control" type="text" :value="normalizedNavbar.design.scroll.border_color" @input="patchDesignState('scroll', 'border_color', $event.target.value)">
                        </div>
                    </label>

                    <label class="field">
                        <span class="field__label">Opacity shadow</span>
                        <input class="field__control" type="number" min="0" max="40" :value="normalizedNavbar.design.scroll.shadow_opacity" @input="patchDesignState('scroll', 'shadow_opacity', $event.target.valueAsNumber)">
                    </label>
                </div>
            </div>
        </div>

        <div class="navbar-settings__items">
            <div class="navbar-settings__items-header">
                <h3 class="section-title">Menu Navbar</h3>
                <button class="button button--ghost" type="button" @click="addItem">Tambah Menu</button>
            </div>

            <div
                v-for="(item, index) in normalizedNavbar.items"
                :key="`navbar-item-${index}`"
                class="navbar-settings__item"
            >
                <div class="navbar-settings__item-header">
                    <strong>Menu {{ index + 1 }}</strong>
                    <button class="button button--ghost-danger" type="button" @click="removeItem(index)">Hapus</button>
                </div>

                <div class="field-grid field-grid--two">
                    <label class="field">
                        <span class="field__label">Nama menu</span>
                        <input class="field__control" type="text" :value="item.label" @input="patchItem(index, { label: $event.target.value })">
                    </label>

                    <label class="field">
                        <span class="field__label">Halaman</span>
                        <select class="field__control" :value="item.page_slug" @change="syncLabelFromPage(index, $event.target.value)">
                            <option value="">-- Pilih halaman --</option>
                            <option v-for="page in pageOptions" :key="page.value" :value="page.value">{{ page.label }}</option>
                        </select>
                    </label>
                </div>

                <div class="navbar-settings__children">
                    <div class="navbar-settings__items-header">
                        <span class="field__label">Sub Halaman</span>
                        <button class="button button--ghost" type="button" @click="addChild(index)">Tambah Sub Halaman</button>
                    </div>

                    <div
                        v-for="(child, childIndex) in item.children"
                        :key="`navbar-child-${index}-${childIndex}`"
                        class="navbar-settings__child"
                    >
                        <div class="field-grid field-grid--two">
                            <label class="field">
                                <span class="field__label">Nama sub menu</span>
                                <input class="field__control" type="text" :value="child.label" @input="patchChild(index, childIndex, { label: $event.target.value })">
                            </label>

                            <label class="field">
                                <span class="field__label">Sub halaman</span>
                                <select class="field__control" :value="child.page_slug" @change="syncChildLabelFromPage(index, childIndex, $event.target.value)">
                                    <option value="">-- Pilih halaman --</option>
                                    <option v-for="page in pageOptions" :key="`${page.value}-${childIndex}`" :value="page.value">{{ page.label }}</option>
                                </select>
                            </label>
                        </div>

                        <button class="button button--ghost-danger" type="button" @click="removeChild(index, childIndex)">
                            Hapus Sub Halaman
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<style scoped>
.navbar-settings {
    display: grid;
    gap: 1.5rem;
}

.navbar-settings__items,
.navbar-settings__item,
.navbar-settings__child,
.navbar-settings__state {
    display: grid;
    gap: 1rem;
}

.navbar-settings__items-header,
.navbar-settings__item-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.navbar-settings__item,
.navbar-settings__child {
    padding: 1rem;
    border: 1px solid var(--ui-border);
    border-radius: 1rem;
    background: white;
}

.navbar-settings__children {
    display: grid;
    gap: 0.8rem;
}

</style>
