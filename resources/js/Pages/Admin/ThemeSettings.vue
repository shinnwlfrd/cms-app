<script setup>
import { computed, watch } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ALLOWED_DIRECTIONS, ALLOWED_TOKENS, buildGradient } from '@/composables/useGradient'
import { applyTheme } from '@/composables/useTheme'

const props = defineProps({
    theme: {
        type: Object,
        required: true,
    },
})

const form = useForm({
    primary_color: props.theme.primary_color,
    secondary_color: props.theme.secondary_color,
    text_color: props.theme.text_color,
    gradient: {
        direction: props.theme.gradient?.direction ?? 'to right',
        colors: [...(props.theme.gradient?.colors ?? ['primary', 'secondary'])],
    },
})

watch(
    () => [form.primary_color, form.secondary_color, form.text_color],
    ([primary, secondary, text]) => {
        applyTheme({
            primary_color: primary,
            secondary_color: secondary,
            text_color: text,
        })
    },
    { immediate: true }
)

const gradientPreview = computed(() => buildGradient(form.gradient))

function submit() {
    form.put('/admin/theme')
}
</script>

<template>
    <Head title="Theme Settings" />

    <div class="admin-shell">
        <header class="admin-header">
            <div>
                <p class="admin-header__eyebrow">CMS Admin</p>
                <h1>Theme Settings</h1>
            </div>

            <div class="admin-header__actions">
                <Link class="button button--ghost" href="/admin/pages">Back to Pages</Link>
                <button class="button button--primary" type="button" :disabled="form.processing" @click="submit">
                    {{ form.processing ? 'Saving...' : 'Save Theme' }}
                </button>
            </div>
        </header>

        <div v-if="$page.props.flash?.success" class="flash flash--success">
            {{ $page.props.flash.success }}
        </div>

        <div v-if="Object.keys(form.errors).length" class="flash flash--error">
            <div v-for="(error, key) in form.errors" :key="key">{{ error }}</div>
        </div>

        <div class="theme-grid">
            <section class="card card--panel">
                <h2 class="section-title">Universal Colors</h2>

                <div class="field-grid">
                    <label class="field">
                        <span class="field__label">Primary Color</span>
                        <div class="color-row">
                            <input v-model="form.primary_color" class="color-row__picker" type="color">
                            <input v-model="form.primary_color" class="field__control" type="text">
                        </div>
                    </label>

                    <label class="field">
                        <span class="field__label">Secondary Color</span>
                        <div class="color-row">
                            <input v-model="form.secondary_color" class="color-row__picker" type="color">
                            <input v-model="form.secondary_color" class="field__control" type="text">
                        </div>
                    </label>

                    <label class="field">
                        <span class="field__label">Text Color</span>
                        <div class="color-row">
                            <input v-model="form.text_color" class="color-row__picker" type="color">
                            <input v-model="form.text_color" class="field__control" type="text">
                        </div>
                    </label>
                </div>

                <h2 class="section-title">Controlled Gradient</h2>

                <div class="field-grid field-grid--two">
                    <label class="field">
                        <span class="field__label">Direction</span>
                        <select v-model="form.gradient.direction" class="field__control">
                            <option v-for="direction in ALLOWED_DIRECTIONS" :key="direction" :value="direction">
                                {{ direction }}
                            </option>
                        </select>
                    </label>

                    <div class="field field--stacked">
                        <span class="field__label">Color Combination</span>
                        <div class="field-grid field-grid--two">
                            <select v-model="form.gradient.colors[0]" class="field__control">
                                <option v-for="token in ALLOWED_TOKENS" :key="`start-${token}`" :value="token">
                                    {{ token }}
                                </option>
                            </select>

                            <select v-model="form.gradient.colors[1]" class="field__control">
                                <option v-for="token in ALLOWED_TOKENS" :key="`end-${token}`" :value="token">
                                    {{ token }}
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card card--panel">
                <h2 class="section-title">Preview</h2>

                <div class="theme-preview">
                    <div class="theme-preview__gradient" :style="{ background: gradientPreview }">
                        <div class="theme-preview__badge">Gradient Preview</div>
                        <h3>Universal styling siap dipakai seluruh halaman.</h3>
                        <p>Admin cukup ubah token global dan seluruh komponen yang patuh pada token akan ikut berubah.</p>
                    </div>

                    <div class="theme-preview__swatches">
                        <div class="swatch">
                            <span class="swatch__color" :style="{ background: 'var(--color-primary)' }" />
                            <div>
                                <strong>Primary</strong>
                                <p>{{ form.primary_color }}</p>
                            </div>
                        </div>

                        <div class="swatch">
                            <span class="swatch__color" :style="{ background: 'var(--color-secondary)' }" />
                            <div>
                                <strong>Secondary</strong>
                                <p>{{ form.secondary_color }}</p>
                            </div>
                        </div>

                        <div class="swatch">
                            <span class="swatch__color swatch__color--text" />
                            <div>
                                <strong>Text</strong>
                                <p>{{ form.text_color }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
