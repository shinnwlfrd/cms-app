<script setup>
import { computed, ref, watch } from 'vue'
import { Head, useForm, usePage } from '@inertiajs/vue3'
import AdminSidebarLayout from '@/Components/Layouts/AdminSidebarLayout.vue'
import PageSettingsPanel from '@/Components/Cms/PageSettingsPanel.vue'
import BuilderPageEditor from '@/Components/Cms/BuilderPageEditor.vue'
import DataPageEditor from '@/Components/Cms/DataPageEditor.vue'
import BuilderRenderer from '@/Components/Cms/BuilderRenderer.vue'
import { layoutComponents } from '@/layoutRegistry'
import { createDataQuery, createSection } from '@/cmsBuilder'
import { useToast } from '@/composables/useToast'
import { useAutosave } from '@/composables/useAutosave'
import { useKeyboardShortcuts } from '@/composables/useKeyboardShortcuts'
import RevisionHistory from '@/Components/Cms/RevisionHistory.vue'

const props = defineProps({
    page: {
        type: Object,
        default: null,
    },
    componentDefinitions: {
        type: Array,
        default: () => [],
    },
    pageOptions: {
        type: Array,
        default: () => [],
    },
})

const isEdit = computed(() => props.page !== null)
const toast = useToast()
const sharedPage = usePage()

const form = useForm({
    title: props.page?.title ?? '',
    slug: props.page?.slug ?? '',
    page_type: props.page?.page_type ?? 'builder',
    layout: props.page?.layout ?? 'default',
    status: props.page?.status ?? 'draft',
    visibility: props.page?.visibility ?? 'public',
    visibility_roles: props.page?.visibility_roles ?? [],
    meta_title: props.page?.meta_title ?? '',
    meta_description: props.page?.meta_description ?? '',
    meta_keywords: props.page?.meta_keywords ?? '',
    open_graph: props.page?.open_graph ?? {
        title: '',
        description: '',
        image: '',
    },
    background_color: props.page?.background_color ?? '#f8fafc',
    published_at: props.page?.published_at ? new Date(props.page.published_at).toISOString().slice(0, 16) : '',
    builder_sections: props.page?.builder_sections?.length ? props.page.builder_sections : [createSection(0)],
    data_schema: props.page?.data_schema ?? [],
    data_entries: props.page?.data_entries ?? [],
    data_query: props.page?.data_query ?? createDataQuery(),
})

const layoutComponent = computed(() => layoutComponents[form.layout] ?? layoutComponents.default)
const renderedDataEntries = computed(() => {
    let rows = [...form.data_entries]

    for (const filter of form.data_query.filters ?? []) {
        if (!filter.field || filter.value === '' || filter.value === null) {
            continue
        }

        rows = rows.filter((entry) => {
            const current = entry[filter.field]
            return filter.operator === 'contains'
                ? String(current ?? '').toLowerCase().includes(String(filter.value).toLowerCase())
                : filter.operator === 'gt'
                    ? Number(current ?? 0) > Number(filter.value)
                    : filter.operator === 'lt'
                        ? Number(current ?? 0) < Number(filter.value)
                        : String(current ?? '') === String(filter.value)
        })
    }

    if (form.data_query.sort_field) {
        rows = rows.sort((left, right) => {
            const a = left[form.data_query.sort_field]
            const b = right[form.data_query.sort_field]
            if (a === b) return 0
            const result = a > b ? 1 : -1
            return form.data_query.sort_direction === 'desc' ? -result : result
        })
    }

    if (form.data_query.limit) {
        rows = rows.slice(0, form.data_query.limit)
    }

    return rows
})

const isSlugManual = ref(false)
const previewShowNavbar = ref(true)
const previewDevice = ref('desktop')

const deviceWidths = { desktop: '100%', tablet: '768px', mobile: '375px' }

const breadcrumb = computed(() => {
    const crumbs = ['Halaman']
    crumbs.push(isEdit.value ? 'Edit Halaman' : 'Buat Halaman')
    if (form.title) crumbs.push(form.title)
    return crumbs
})

function slugify(text) {
    return text.toString().toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^\w\-]+/g, '')
        .replace(/\-\-+/g, '-')
        .replace(/^-+/, '')
        .replace(/-+$/, '');
}

watch(() => form.title, (newTitle) => {
    if (!isSlugManual.value) {
        form.slug = slugify(newTitle)
    }
})

// Bridge flash messages to toast
watch(() => sharedPage.props.flash, (flash) => {
    if (flash?.success) toast.success(flash.success)
    if (flash?.error) toast.error(flash.error)
}, { deep: true })

// Autosave
const autosaveKey = computed(() => props.page?.id ?? 'new')
const { lastSavedAt, hasDraft, draftIsNewer, saveDraft, getDraftData, clearDraft } = useAutosave(
    autosaveKey.value,
    () => form.data(),
    {
        interval: 30000,
        serverTimestamp: props.page?.updated_at ? new Date(props.page.updated_at).getTime() : null,
    }
)

const autosaveLabel = computed(() => {
    if (!lastSavedAt.value) return null
    const date = new Date(lastSavedAt.value)
    return `Tersimpan lokal ${date.toLocaleTimeString('id-ID')}`
})

function restoreDraft() {
    const data = getDraftData()
    if (!data) return

    Object.keys(data).forEach(key => {
        if (key in form) {
            form[key] = data[key]
        }
    })
    clearDraft()
    toast.info('Draft lokal berhasil dipulihkan.')
}

function submit() {
    const options = {
        onSuccess: () => {
            clearDraft()
        },
        onError: () => {
            toast.error('Terjadi kesalahan saat menyimpan halaman.')
        },
    }

    if (isEdit.value) {
        form.put(`/admin/pages/${props.page.id}`, options)
        return
    }

    form.post('/admin/pages', options)
}

// Keyboard shortcuts
useKeyboardShortcuts({
    'ctrl+s': () => {
        if (!form.processing) {
            submit()
            toast.info('Menyimpan halaman...')
        }
    },
})
</script>

<template>
    <Head :title="isEdit ? `Edit ${form.title || 'Halaman'}` : 'Buat Halaman'" />

    <AdminSidebarLayout :title="isEdit ? 'Edit Halaman' : 'Buat Halaman'" eyebrow="Admin CMS">
        <template #header-actions>
            <span v-if="autosaveLabel" class="autosave-indicator">{{ autosaveLabel }}</span>
            <button class="button button--primary" type="button" :disabled="form.processing" @click="submit">
                {{ form.processing ? 'Menyimpan...' : 'Simpan Halaman' }}
            </button>
        </template>

        <div v-if="draftIsNewer" class="flash flash--info">
            <span>Ditemukan draft lokal yang lebih baru dari versi tersimpan.</span>
            <button class="button button--ghost" type="button" @click="restoreDraft">Pulihkan Draft</button>
            <button class="button button--ghost" type="button" @click="clearDraft">Abaikan</button>
        </div>

        <div v-if="$page.props.flash?.success" class="flash flash--success">
            {{ $page.props.flash.success }}
        </div>

        <div v-if="Object.keys(form.errors).length" class="flash flash--error">
            <div v-for="(error, key) in form.errors" :key="key">{{ error }}</div>
        </div>

        <nav class="editor-breadcrumb">
            <span v-for="(crumb, i) in breadcrumb" :key="i">
                <span v-if="i > 0" class="editor-breadcrumb__sep">→</span>
                <span :class="{ 'editor-breadcrumb__current': i === breadcrumb.length - 1 }">{{ crumb }}</span>
            </span>
        </nav>

        <div class="editor-grid">
            <div class="editor-stack">
                <PageSettingsPanel :form="form" />

                <RevisionHistory v-if="isEdit" :page-id="page.id" />

                <BuilderPageEditor
                    v-if="form.page_type === 'builder'"
                    v-model="form.builder_sections"
                    :page-options="pageOptions"
                />

                <DataPageEditor
                    v-else
                    :schema="form.data_schema"
                    :entries="form.data_entries"
                    :query="form.data_query"
                    @update:schema="form.data_schema = $event"
                    @update:entries="form.data_entries = $event"
                    @update:query="form.data_query = $event"
                />
            </div>

            <section class="card card--panel preview-panel">
                <div class="preview-header">
                    <h2 class="section-title">Pratinjau Langsung</h2>
                    <div class="preview-header__actions">
                        <div class="device-toggle">
                            <button v-for="device in ['desktop', 'tablet', 'mobile']" :key="device"
                                :class="['device-toggle__btn', { 'device-toggle__btn--active': previewDevice === device }]"
                                type="button" @click="previewDevice = device"
                            >
                                {{ device === 'desktop' ? '🖥' : device === 'tablet' ? '📱' : '📲' }}
                            </button>
                        </div>
                        <label class="preview-toggle">
                            <input v-model="previewShowNavbar" type="checkbox">
                            <span>Navbar</span>
                        </label>
                        <span :class="['status-badge', `status-badge--${form.status}`]">
                            {{ form.status }}
                        </span>
                    </div>
                </div>

                <div class="preview-viewport">
                    <div class="preview-device-frame" :style="{ maxWidth: deviceWidths[previewDevice] }">
                        <component
                            :is="layoutComponent"
                            :title="form.title"
                            gradient-style="var(--gradient-primary)"
                            :background-color="form.background_color"
                            :full-bleed="form.page_type === 'builder'"
                            :show-title="form.page_type !== 'builder'"
                            :show-navbar="previewShowNavbar"
                        >
                        <div v-if="form.page_type === 'builder' && form.builder_sections.length === 0" class="preview-empty">
                            Tambahkan section dari panel kiri untuk mulai membangun halaman.
                        </div>

                        <BuilderRenderer
                            v-if="form.page_type === 'builder'"
                            :sections="form.builder_sections"
                            :data-page-sources="{}"
                        />

                        <section v-else class="data-page-preview">
                            <div class="data-page-preview__header">
                                <h3>{{ form.title || 'Data Page' }}</h3>
                                <p>{{ renderedDataEntries.length }} rows</p>
                            </div>

                            <div class="data-page-preview__table-wrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th v-for="field in form.data_schema" :key="field.name">{{ field.label }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(entry, index) in renderedDataEntries" :key="index">
                                            <td v-for="field in form.data_schema" :key="`${index}-${field.name}`">{{ entry[field.name] }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </component>
                    </div>
                </div>
            </section>
        </div>
    </AdminSidebarLayout>
</template>

<style scoped>
.editor-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.15rem;
    margin-bottom: 1rem;
    padding: 0.65rem 1rem;
    border-radius: 0.85rem;
    background: var(--ui-soft);
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--ui-muted);
}

.editor-breadcrumb__sep {
    margin: 0 0.3rem;
    opacity: 0.5;
}

.editor-breadcrumb__current {
    color: var(--color-primary);
    font-weight: 700;
}

.preview-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.preview-header__actions {
    display: flex;
    align-items: center;
    gap: 0.6rem;
}

.preview-header .section-title {
    margin-bottom: 0;
}

.device-toggle {
    display: flex;
    gap: 0.2rem;
    padding: 0.2rem;
    border-radius: 0.7rem;
    background: var(--ui-soft);
}

.device-toggle__btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 2rem;
    height: 2rem;
    border: none;
    border-radius: 0.5rem;
    background: transparent;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.15s ease;
}

.device-toggle__btn--active {
    background: white;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
}

.preview-toggle {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.82rem;
    font-weight: 600;
}

.preview-toggle input {
    width: 1rem;
    height: 1rem;
}

.status-badge {
    padding: 0.25rem 0.6rem;
    border-radius: 9999px;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.status-badge--draft {
    background: #f1f5f9;
    color: #64748b;
}

.status-badge--published {
    background: #dcfce7;
    color: #15803d;
}

.preview-empty {
    padding: 4rem 2rem;
    text-align: center;
    color: #94a3b8;
    background: #f8fafc;
    border: 2px dashed #e2e8f0;
    border-radius: 1rem;
}

.editor-stack {
    display: grid;
    gap: 1.5rem;
}

.preview-panel {
    position: sticky;
    top: 1rem;
    display: grid;
    grid-template-rows: auto minmax(0, 1fr);
    gap: 0.75rem;
    height: calc(100vh - 2rem);
    padding: 1rem;
    overflow: hidden;
}

.preview-viewport {
    min-height: 0;
    border-radius: 1rem;
    overflow: auto;
    background: #e2e8f0;
    display: flex;
    justify-content: center;
}

.preview-device-frame {
    width: 100%;
    min-height: 100%;
    transition: max-width 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    background: white;
}

.data-page-preview {
    display: grid;
    gap: 1rem;
    padding: 1rem;
    border-radius: 1rem;
    background: white;
}

.data-page-preview__header h3,
.data-page-preview__header p {
    margin: 0;
}

.data-page-preview__header p {
    margin-top: 0.35rem;
    color: var(--ui-muted);
}

.data-page-preview__table-wrap {
    overflow-x: auto;
}

@media (max-width: 1080px) {
    .preview-panel {
        position: static;
        height: min(100vh, 56rem);
    }
}

.autosave-indicator {
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--ui-muted);
    white-space: nowrap;
    animation: autosave-pulse 2s ease-in-out;
}

@keyframes autosave-pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.flash--info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: #dbeafe;
    border: 1px solid #93c5fd;
    color: #1e40af;
}
</style>
