<script setup>
import { computed } from 'vue'
import { Head, usePage } from '@inertiajs/vue3'
import { blockComponents } from '@/blockRegistry'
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
</script>

<template>
    <Head :title="page.title" />

    <component :is="layoutComponent" :gradient-style="pageGradient">
        <template v-for="(block, index) in page.content" :key="`${block.type}-${index}`">
            <component :is="blockComponents[block.type]" v-if="blockComponents[block.type]" v-bind="block.data" />
        </template>
    </component>
</template>
