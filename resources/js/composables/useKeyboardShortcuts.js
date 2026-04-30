import { onMounted, onUnmounted } from 'vue'

/**
 * useKeyboardShortcuts — mendaftarkan keyboard shortcut global.
 *
 * @param {Record<string, Function>} shortcuts - Map dari shortcut key ke handler.
 *   Format key: "ctrl+s", "ctrl+z", "ctrl+shift+z"
 *   Contoh: { 'ctrl+s': () => save(), 'ctrl+z': () => undo() }
 */
export function useKeyboardShortcuts(shortcuts) {
    function handleKeyDown(event) {
        const key = buildKeyCombo(event)
        const handler = shortcuts[key]

        if (handler) {
            event.preventDefault()
            handler(event)
        }
    }

    function buildKeyCombo(event) {
        const parts = []
        if (event.ctrlKey || event.metaKey) parts.push('ctrl')
        if (event.shiftKey) parts.push('shift')
        if (event.altKey) parts.push('alt')

        const keyName = event.key.toLowerCase()

        // Hindari duplikasi modifier sebagai key name
        if (!['control', 'shift', 'alt', 'meta'].includes(keyName)) {
            parts.push(keyName)
        }

        return parts.join('+')
    }

    onMounted(() => {
        document.addEventListener('keydown', handleKeyDown)
    })

    onUnmounted(() => {
        document.removeEventListener('keydown', handleKeyDown)
    })
}
