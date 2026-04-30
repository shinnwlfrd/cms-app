<script setup>
import { computed } from 'vue'
import { Head, usePage } from '@inertiajs/vue3'
import BuilderRenderer from '@/Components/Cms/BuilderRenderer.vue'
import { layoutComponents } from '@/layoutRegistry'
import { buildGradient } from '@/composables/useGradient'

const props = defineProps({
    page: {
        type: Object,
        required: true,
    },
})

const sharedPage = usePage()
const layoutComponent = computed(() => layoutComponents[props.page.layout] ?? layoutComponents.default)
const pageGradient = computed(() => buildGradient(sharedPage.props.theme.gradient))
const dataEntries = computed(() => props.page.data_entries ?? [])
const isBuilderPage = computed(() => props.page.page_type === 'builder')
</script>

<template>
    <Head>
        <title>{{ page.meta_title || page.title }}</title>
        <meta v-if="page.meta_description" name="description" :content="page.meta_description">
        <meta v-if="page.meta_keywords" name="keywords" :content="page.meta_keywords">
        <meta v-if="page.open_graph?.title" property="og:title" :content="page.open_graph.title">
        <meta v-if="page.open_graph?.description" property="og:description" :content="page.open_graph.description">
        <meta v-if="page.open_graph?.image" property="og:image" :content="page.open_graph.image">
    </Head>

    <component
        :is="layoutComponent"
        :gradient-style="pageGradient"
        :title="page.title"
        :background-color="page.background_color"
        :full-bleed="isBuilderPage"
        :show-title="!isBuilderPage"
    >
        <BuilderRenderer
            v-if="page.page_type === 'builder'"
            :sections="page.builder_sections"
            :data-page-sources="page.data_page_sources"
        />

        <section v-else class="public-data-page">
            <header class="public-data-page__header">
                <h2>{{ page.title }}</h2>
                <p>{{ dataEntries.length }} rows</p>
            </header>

            <div class="public-data-page__table-wrap">
                <table class="public-data-page__table">
                    <thead>
                        <tr>
                            <th v-for="field in page.data_schema" :key="field.name">{{ field.label }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(entry, index) in dataEntries" :key="index">
                            <td v-for="field in page.data_schema" :key="`${index}-${field.name}`">{{ entry[field.name] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </component>
</template>

<style scoped>
.public-data-page {
    display: grid;
    gap: 1rem;
    padding: 1rem;
    border-radius: 1rem;
    background: white;
}

.public-data-page__header h2,
.public-data-page__header p {
    margin: 0;
}

.public-data-page__header p {
    margin-top: 0.35rem;
    color: var(--ui-muted);
}

.public-data-page__table-wrap {
    overflow-x: auto;
}

.public-data-page__table {
    width: 100%;
    border-collapse: collapse;
}

.public-data-page__table th,
.public-data-page__table td {
    padding: 0.85rem 1rem;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
}
</style>
