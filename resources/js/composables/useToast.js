import { ref } from 'vue'

const toasts = ref([])
let toastId = 0

export function useToast() {
    function add(message, type = 'success', duration = 4000) {
        const id = ++toastId

        toasts.value.push({ id, message, type, leaving: false })

        if (duration > 0) {
            setTimeout(() => dismiss(id), duration)
        }

        // Max 5 toasts visible
        if (toasts.value.length > 5) {
            dismiss(toasts.value[0].id)
        }
    }

    function dismiss(id) {
        const toast = toasts.value.find(t => t.id === id)
        if (toast) {
            toast.leaving = true
            setTimeout(() => {
                toasts.value = toasts.value.filter(t => t.id !== id)
            }, 300)
        }
    }

    function success(message, duration) {
        add(message, 'success', duration)
    }

    function error(message, duration = 6000) {
        add(message, 'error', duration)
    }

    function info(message, duration) {
        add(message, 'info', duration)
    }

    function warning(message, duration = 5000) {
        add(message, 'warning', duration)
    }

    return { toasts, add, dismiss, success, error, info, warning }
}
