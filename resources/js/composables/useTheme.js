import { buildGradient } from './useGradient'

export function applyTheme(theme = {}) {
    const root = document.documentElement

    root.style.setProperty('--color-primary', theme.primary_color ?? '#2563eb')
    root.style.setProperty('--color-secondary', theme.secondary_color ?? '#0f766e')
    root.style.setProperty('--color-text', theme.text_color ?? '#111827')

    if (theme.gradient) {
        root.style.setProperty('--gradient-primary', buildGradient(theme.gradient))
    }
}
