<script setup>
import { computed, watch } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import { ALLOWED_DIRECTIONS, ALLOWED_TOKENS, buildGradient } from '@/composables/useGradient'
import { applyTheme } from '@/composables/useTheme'
import AdminSidebarLayout from '@/Components/Layouts/AdminSidebarLayout.vue'
import NavbarSettingsForm from '@/Components/Forms/NavbarSettingsForm.vue'
import UniversalNavbar from '@/Components/UniversalNavbar.vue'

const props = defineProps({
    theme: {
        type: Object,
        required: true,
    },
    pages: {
        type: Array,
        default: () => [],
    },
})

const form = useForm({
    primary_color: props.theme.primary_color,
    secondary_color: props.theme.secondary_color,
    text_color: props.theme.text_color,
    navbar: props.theme.navbar ?? {
        brand_text: 'CMS App',
        brand_url: '/admin/pages',
        items: [],
        design: {
            variant: 'glass',
            background_color: '#ffffff',
            text_color: '#111827',
            accent_color: '#2563eb',
            dropdown_background_color: '#ffffff',
            dropdown_text_color: '#111827',
            border_color: '#d7e3f0',
            container_width: 1120,
            padding_x: 24,
            padding_y: 14,
            border_radius: 20,
            shadow_opacity: 12,
        },
    },
    gradient: {
        direction: props.theme.gradient?.direction ?? 'to right',
        colors: [...(props.theme.gradient?.colors ?? ['primary', 'secondary'])],
    },
})

watch(
    () => [form.primary_color, form.secondary_color, form.text_color, form.gradient],
    ([primary, secondary, text, gradient]) => {
        applyTheme({
            primary_color: primary,
            secondary_color: secondary,
            text_color: text,
            gradient: gradient,
        })
    },
    { deep: true, immediate: true }
)

const gradientPreview = computed(() => buildGradient(form.gradient))

function submit() {
    form.put('/admin/theme')
}
</script>

<template>
    <Head title="Pengaturan Tema" />

    <AdminSidebarLayout title="Pengaturan Tema" eyebrow="Admin CMS">
        <template #header-actions>
            <button class="button button--primary" type="button" :disabled="form.processing" @click="submit">
                {{ form.processing ? 'Menyimpan...' : 'Simpan Tema' }}
            </button>
        </template>

        <div v-if="$page.props.flash?.success" class="flash flash--success">
            {{ $page.props.flash.success }}
        </div>

        <div v-if="Object.keys(form.errors).length" class="flash flash--error">
            <div v-for="(error, key) in form.errors" :key="key">{{ error }}</div>
        </div>

        <div class="theme-grid">
            <section class="card card--panel">
                <h2 class="section-title">Warna Universal</h2>

                <div class="field-grid">
                    <label class="field">
                        <span class="field__label">Warna utama</span>
                        <div class="color-row">
                            <input v-model="form.primary_color" class="color-row__picker" type="color">
                            <input v-model="form.primary_color" class="field__control" type="text">
                        </div>
                    </label>

                    <label class="field">
                        <span class="field__label">Warna sekunder</span>
                        <div class="color-row">
                            <input v-model="form.secondary_color" class="color-row__picker" type="color">
                            <input v-model="form.secondary_color" class="field__control" type="text">
                        </div>
                    </label>

                    <label class="field">
                        <span class="field__label">Warna teks</span>
                        <div class="color-row">
                            <input v-model="form.text_color" class="color-row__picker" type="color">
                            <input v-model="form.text_color" class="field__control" type="text">
                        </div>
                    </label>
                </div>

                <h2 class="section-title">Gradient Terkontrol</h2>

                <div class="field-grid field-grid--two">
                    <label class="field">
                        <span class="field__label">Arah</span>
                        <select v-model="form.gradient.direction" class="field__control">
                            <option v-for="direction in ALLOWED_DIRECTIONS" :key="direction" :value="direction">
                                {{ direction }}
                            </option>
                        </select>
                    </label>

                    <div class="field field--stacked">
                        <span class="field__label">Kombinasi warna</span>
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

                <h2 class="section-title">Navbar Universal</h2>
                <NavbarSettingsForm v-model="form.navbar" :pages="pages" />
            </section>

            <section class="card card--panel">
                <h2 class="section-title">Pratinjau Tema</h2>

                <div class="theme-preview">
                    <div class="theme-preview__navbar">
                        <h3 class="section-title">Pratinjau Navbar</h3>
                        <div class="theme-preview__navbar-shell">
                            <UniversalNavbar :navbar="form.navbar" />
                        </div>
                    </div>

                    <div class="theme-preview__gradient" :style="{ background: gradientPreview }">
                        <div class="theme-preview__badge">Pratinjau Gradient</div>
                        <h3>Gaya universal siap dipakai di seluruh halaman.</h3>
                        <p>Admin cukup ubah token global dan seluruh komponen yang patuh pada token akan ikut berubah.</p>
                    </div>

                    <div class="theme-preview__swatches">
                        <div class="swatch">
                            <span class="swatch__color" :style="{ background: 'var(--color-primary)' }" />
                            <div>
                                <strong>Utama</strong>
                                <p>{{ form.primary_color }}</p>
                            </div>
                        </div>

                        <div class="swatch">
                            <span class="swatch__color" :style="{ background: 'var(--color-secondary)' }" />
                            <div>
                                <strong>Sekunder</strong>
                                <p>{{ form.secondary_color }}</p>
                            </div>
                        </div>

                        <div class="swatch">
                            <span class="swatch__color swatch__color--text" />
                            <div>
                                <strong>Teks</strong>
                                <p>{{ form.text_color }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </AdminSidebarLayout>
</template>
