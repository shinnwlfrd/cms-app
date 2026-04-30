<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
    form: {
        type: Object,
        required: true,
    },
})

const activeTab = ref('general')

const metaTitleLength = computed(() => (props.form.meta_title ?? '').length)
const metaDescLength = computed(() => (props.form.meta_description ?? '').length)

function seoStatus(length, min, max) {
    if (length === 0) return 'empty'
    if (length >= min && length <= max) return 'good'
    if (length < min) return 'short'
    return 'long'
}

const titleStatus = computed(() => seoStatus(metaTitleLength.value, 50, 60))
const descStatus = computed(() => seoStatus(metaDescLength.value, 120, 160))
</script>

<template>
    <section class="card card--panel">
        <div class="settings-tabs">
            <button
                :class="['settings-tab', { 'settings-tab--active': activeTab === 'general' }]"
                type="button"
                @click="activeTab = 'general'"
            >
                Pengaturan Halaman
            </button>
            <button
                :class="['settings-tab', { 'settings-tab--active': activeTab === 'seo' }]"
                type="button"
                @click="activeTab = 'seo'"
            >
                SEO & Meta
                <span v-if="titleStatus === 'good' && descStatus === 'good'" class="settings-tab__badge settings-tab__badge--good">✓</span>
            </button>
        </div>

        <!-- Tab: Pengaturan Umum -->
        <div v-show="activeTab === 'general'" class="field-grid">
            <div class="field-grid field-grid--two">
                <label class="field">
                    <span class="field__label">Judul</span>
                    <input v-model="form.title" class="field__control" type="text">
                </label>

                <label class="field">
                    <span class="field__label">Slug / URL</span>
                    <input v-model="form.slug" class="field__control" type="text">
                </label>
            </div>

            <div class="field-grid field-grid--two">
                <label class="field">
                    <span class="field__label">Tipe Halaman</span>
                    <select v-model="form.page_type" class="field__control">
                        <option value="builder">Halaman Builder</option>
                        <option value="data">Halaman Data</option>
                    </select>
                </label>

                <label class="field">
                    <span class="field__label">Status</span>
                    <select v-model="form.status" class="field__control">
                        <option value="draft">Draft</option>
                        <option value="published">Dipublikasikan</option>
                    </select>
                </label>
            </div>

            <div class="field-grid field-grid--two">
                <label class="field">
                    <span class="field__label">Visibilitas</span>
                    <select v-model="form.visibility" class="field__control">
                        <option value="public">Publik</option>
                        <option value="private">Private</option>
                        <option value="role-based">Berdasarkan Role</option>
                    </select>
                </label>

                <label class="field">
                    <span class="field__label">Layout</span>
                    <select v-model="form.layout" class="field__control">
                        <option value="default">Standar</option>
                        <option value="landing">Landing</option>
                        <option value="minimal">Minimal</option>
                    </select>
                </label>

                <label class="field">
                    <span class="field__label">Warna Background</span>
                    <div class="color-row">
                        <input v-model="form.background_color" class="color-row__picker" type="color">
                        <input v-model="form.background_color" class="field__control" type="text">
                    </div>
                </label>
            </div>

            <label v-if="form.visibility === 'role-based'" class="field">
                <span class="field__label">Role yang Diizinkan</span>
                <select v-model="form.visibility_roles" class="field__control field__control--multiselect" multiple>
                    <option value="admin">admin</option>
                    <option value="user">user</option>
                    <option value="guest">guest</option>
                </select>
            </label>

            <label class="field">
                <span class="field__label">Jadwal Publikasi</span>
                <input v-model="form.published_at" class="field__control" type="datetime-local">
                <span class="field__hint">Kosongkan untuk publish manual. Jika diisi, halaman akan otomatis dipublikasikan pada waktu tersebut.</span>
            </label>
        </div>

        <!-- Tab: SEO & Meta -->
        <div v-show="activeTab === 'seo'" class="field-grid">
            <div class="field">
                <div class="field__label-row">
                    <span class="field__label">Meta Title</span>
                    <span :class="['seo-counter', `seo-counter--${titleStatus}`]">
                        {{ metaTitleLength }} / 50–60
                    </span>
                </div>
                <input v-model="form.meta_title" class="field__control" type="text" placeholder="Judul untuk mesin pencari">
                <div :class="['seo-hint', `seo-hint--${titleStatus}`]">
                    <template v-if="titleStatus === 'empty'">Belum diisi</template>
                    <template v-else-if="titleStatus === 'short'">Terlalu pendek — idealnya 50–60 karakter</template>
                    <template v-else-if="titleStatus === 'good'">✓ Panjang ideal</template>
                    <template v-else>Terlalu panjang — bisa terpotong di hasil pencarian</template>
                </div>
            </div>

            <div class="field">
                <div class="field__label-row">
                    <span class="field__label">Meta Description</span>
                    <span :class="['seo-counter', `seo-counter--${descStatus}`]">
                        {{ metaDescLength }} / 120–160
                    </span>
                </div>
                <textarea v-model="form.meta_description" class="field__control field__control--textarea" placeholder="Deskripsi singkat halaman untuk mesin pencari" />
                <div :class="['seo-hint', `seo-hint--${descStatus}`]">
                    <template v-if="descStatus === 'empty'">Belum diisi</template>
                    <template v-else-if="descStatus === 'short'">Terlalu pendek — idealnya 120–160 karakter</template>
                    <template v-else-if="descStatus === 'good'">✓ Panjang ideal</template>
                    <template v-else>Terlalu panjang — bisa terpotong di hasil pencarian</template>
                </div>
            </div>

            <label class="field">
                <span class="field__label">Meta Keywords</span>
                <input v-model="form.meta_keywords" class="field__control" type="text" placeholder="kata kunci, dipisahkan, koma">
            </label>

            <h3 class="section-title" style="margin-top: 0.5rem;">Open Graph</h3>
            <div class="field-grid field-grid--two">
                <label class="field"><span class="field__label">OG Title</span><input v-model="form.open_graph.title" class="field__control" type="text"></label>
                <label class="field"><span class="field__label">OG Image</span><input v-model="form.open_graph.image" class="field__control" type="text"></label>
            </div>
            <label class="field"><span class="field__label">OG Description</span><textarea v-model="form.open_graph.description" class="field__control field__control--textarea" /></label>

            <!-- SEO Preview Card -->
            <div class="seo-preview">
                <p class="seo-preview__label">Pratinjau Pencarian Google</p>
                <div class="seo-preview__card">
                    <p class="seo-preview__title">{{ form.meta_title || form.title || 'Judul Halaman' }}</p>
                    <p class="seo-preview__url">/page/{{ form.slug || 'halaman-baru' }}</p>
                    <p class="seo-preview__desc">{{ form.meta_description || 'Deskripsi halaman akan ditampilkan di sini...' }}</p>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.settings-tabs {
    display: flex;
    gap: 0.25rem;
    margin-bottom: 1.25rem;
    padding: 0.3rem;
    border-radius: 1rem;
    background: var(--ui-soft);
}

.settings-tab {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    padding: 0.7rem 1rem;
    border: none;
    border-radius: 0.75rem;
    background: transparent;
    color: var(--ui-muted);
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.settings-tab:hover {
    color: var(--color-text);
}

.settings-tab--active {
    background: white;
    color: var(--color-primary);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

.settings-tab__badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 1.1rem;
    height: 1.1rem;
    border-radius: 999px;
    font-size: 0.65rem;
}

.settings-tab__badge--good {
    background: #dcfce7;
    color: #15803d;
}

.field__label-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.45rem;
}

.seo-counter {
    font-size: 0.78rem;
    font-weight: 700;
    padding: 0.15rem 0.5rem;
    border-radius: 999px;
}

.seo-counter--empty {
    color: var(--ui-muted);
}

.seo-counter--short {
    background: #fef3c7;
    color: #92400e;
}

.seo-counter--good {
    background: #dcfce7;
    color: #15803d;
}

.seo-counter--long {
    background: #fee2e2;
    color: #b91c1c;
}

.seo-hint {
    font-size: 0.78rem;
    font-weight: 600;
    margin-top: 0.35rem;
}

.seo-hint--empty { color: var(--ui-muted); }
.seo-hint--short { color: #92400e; }
.seo-hint--good { color: #15803d; }
.seo-hint--long { color: #b91c1c; }

.seo-preview {
    margin-top: 0.5rem;
}

.seo-preview__label {
    margin: 0 0 0.5rem;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--ui-muted);
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.seo-preview__card {
    padding: 1rem 1.25rem;
    border: 1px solid var(--ui-border);
    border-radius: 0.85rem;
    background: white;
}

.seo-preview__title {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 600;
    color: #1a0dab;
    line-height: 1.3;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.seo-preview__url {
    margin: 0.2rem 0 0.35rem;
    font-size: 0.82rem;
    color: #15803d;
}

.seo-preview__desc {
    margin: 0;
    font-size: 0.88rem;
    color: #4d5156;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.field__hint {
    display: block;
    margin-top: 0.35rem;
    font-size: 0.78rem;
    color: var(--ui-muted);
    line-height: 1.4;
}
</style>
