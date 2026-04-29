const ALLOWED_TOKENS = ['primary', 'secondary', 'text']
const ALLOWED_DIRECTIONS = ['to right', 'to left', 'to top', 'to bottom']

const TOKEN_MAP = {
    primary: 'var(--color-primary)',
    secondary: 'var(--color-secondary)',
    text: 'var(--color-text)',
}

export function buildGradient(config = {}) {
    const direction = ALLOWED_DIRECTIONS.includes(config.direction)
        ? config.direction
        : 'to right'

    const colors = (config.colors ?? [])
        .filter((token) => ALLOWED_TOKENS.includes(token))
        .slice(0, 2)
        .map((token) => TOKEN_MAP[token])

    if (colors.length < 2) {
        return 'var(--color-primary)'
    }

    return `linear-gradient(${direction}, ${colors.join(', ')})`
}

export { ALLOWED_DIRECTIONS, ALLOWED_TOKENS }
