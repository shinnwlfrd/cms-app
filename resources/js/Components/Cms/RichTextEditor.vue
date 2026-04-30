<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
})

const emit = defineEmits(['update:modelValue'])
const editorRef = ref(null)

watch(
    () => props.modelValue,
    (value) => {
        if (editorRef.value && editorRef.value.innerHTML !== value) {
            editorRef.value.innerHTML = value || ''
        }
    },
    { immediate: true }
)

function exec(command, value = null) {
    document.execCommand(command, false, value)
    sync()
}

function sync() {
    emit('update:modelValue', editorRef.value?.innerHTML ?? '')
}
</script>

<template>
    <div class="rich-editor">
        <div class="rich-editor__toolbar">
            <button class="button button--ghost" type="button" @click="exec('bold')"><strong>B</strong></button>
            <button class="button button--ghost" type="button" @click="exec('italic')"><em>I</em></button>
            <button class="button button--ghost" type="button" @click="exec('underline')"><u>U</u></button>
            <button class="button button--ghost" type="button" @click="exec('insertUnorderedList')">List</button>
            <button class="button button--ghost" type="button" @click="exec('formatBlock', '<blockquote>')">Quote</button>
        </div>

        <div
            ref="editorRef"
            class="rich-editor__surface"
            contenteditable="true"
            @input="sync"
        />
    </div>
</template>

<style scoped>
.rich-editor {
    display: grid;
    gap: 0.75rem;
}

.rich-editor__toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.rich-editor__toolbar .button {
    padding: 0.55rem 0.8rem;
}

.rich-editor__surface {
    min-height: 12rem;
    padding: 0.9rem 1rem;
    border: 1px solid var(--ui-border);
    border-radius: 0.9rem;
    background: white;
    color: var(--color-text);
    line-height: 1.7;
    outline: none;
}

.rich-editor__surface :deep(blockquote) {
    margin: 0.75rem 0;
    padding-left: 1rem;
    border-left: 3px solid var(--color-primary);
    color: var(--ui-muted);
}
</style>
