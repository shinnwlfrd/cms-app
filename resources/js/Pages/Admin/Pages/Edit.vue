<script setup>
import { computed } from 'vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import BlockBuilder from '@/Components/BlockBuilder.vue'
import { blockComponents } from '@/blockRegistry'
import { layoutComponents } from '@/layoutRegistry'
import { buildGradient } from '@/composables/useGradient'

const props = defineProps({
    page: {
        type: Object,
        default: null,
    },
    schemas: {
        type: Array,
        default: () => [],
    },
})

const isEdit = computed(() => props.page !== null)
const sharedPage = usePage()

const form = useForm({
    title: props.page?.title ?? '',
    slug: props.page?.slug ?? '',
    layout: props.page?.layout ?? 'default',
    status: props.page?.status ?? 'draft',
    content: props.page?.content ?? [],
})

const layoutComponent = computed(() => layoutComponents[form.layout] ?? layoutComponents.default)
const previewGradient = computed(() => buildGradient(sharedPage.props.theme.gradient))

function submit() {
    if (isEdit.value) {
        form.put(`/admin/pages/${props.page.id}`)
        return
    }

    form.post('/admin/pages')
}
</script>

<template>
    <Head :title="isEdit ? `Edit ${form.title || 'Page'}` : 'Create Page'" />

    <div class="admin-shell">
        <header class="admin-header">
            <div>
                <p class="admin-header__eyebrow">CMS Admin</p>
                <h1>{{ isEdit ? 'Edit Page' : 'Create Page' }}</h1>
            </div>

            <div class="admin-header__actions">
                <Link class="button button--ghost" href="/admin/pages">Back</Link>
                <button class="button button--primary" type="button" :disabled="form.processing" @click="submit">
                    {{ form.processing ? 'Saving...' : 'Save Page' }}
                </button>
            </div>
        </header>

        <div v-if="$page.props.flash?.success" class="flash flash--success">
            {{ $page.props.flash.success }}
        </div>

        <div v-if="Object.keys(form.errors).length" class="flash flash--error">
            <div v-for="(error, key) in form.errors" :key="key">{{ error }}</div>
        </div>

        <div class="editor-grid">
            <section class="card card--panel">
                <h2 class="section-title">Page Settings</h2>

                <label class="field">
                    <span class="field__label">Title</span>
                    <input v-model="form.title" class="field__control" type="text">
                </label>

                <label class="field">
                    <span class="field__label">Slug</span>
                    <input v-model="form.slug" class="field__control" type="text" placeholder="auto-generated jika kosong">
                </label>

                <div class="field-grid field-grid--two">
                    <label class="field">
                        <span class="field__label">Layout</span>
                        <select v-model="form.layout" class="field__control">
                            <option value="default">Default</option>
                            <option value="landing">Landing</option>
                            <option value="minimal">Minimal</option>
                        </select>
                    </label>

                    <label class="field">
                        <span class="field__label">Status</span>
                        <select v-model="form.status" class="field__control">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </label>
                </div>

                <h2 class="section-title">Page Builder</h2>
                <BlockBuilder v-model="form.content" :schemas="schemas" />
            </section>

            <section class="card card--panel">
                <h2 class="section-title">Live Preview</h2>
                <component :is="layoutComponent" :gradient-style="previewGradient">
                    <div v-if="form.content.length === 0" class="preview-empty">
                        Tambahkan block dari panel kiri untuk mulai membangun halaman.
                    </div>

                    <template v-for="(block, index) in form.content" :key="`${block.type}-${index}`">
                        <component
                            :is="blockComponents[block.type]"
                            v-if="blockComponents[block.type]"
                            v-bind="block.data"
                            :preview-mode="true"
                        />
                    </template>
                </component>
            </section>
        </div>
    </div>
</template>
