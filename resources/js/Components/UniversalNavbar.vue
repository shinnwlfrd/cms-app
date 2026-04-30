<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'

const props = defineProps({
    navbar: {
        type: Object,
        default: () => ({}),
    },
})

const mobileOpen = ref(false)
const isScrolled = ref(false)
const page = usePage()

const normalizedNavbar = computed(() => ({
    brand_text: props.navbar?.brand_text ?? 'CMS App',
    brand_url: normalizePath(props.navbar?.brand_url ?? '/'),
    items: Array.isArray(props.navbar?.items) ? props.navbar.items : [],
    design: (() => {
        const design = props.navbar?.design ?? {}

        return {
            variant: design.variant ?? 'glass',
            accent_color: design.accent_color ?? '#2563eb',
            dropdown_background_color: design.dropdown_background_color ?? '#ffffff',
            dropdown_text_color: design.dropdown_text_color ?? '#111827',
            container_width: Number(design.container_width ?? 1120),
            padding_x: Number(design.padding_x ?? 24),
            padding_y: Number(design.padding_y ?? 14),
            border_radius: Number(design.border_radius ?? 20),
            idle: {
                background_color: design.idle?.background_color ?? design.background_color ?? '#ffffff',
                text_color: design.idle?.text_color ?? design.text_color ?? '#111827',
                border_color: design.idle?.border_color ?? design.border_color ?? '#d7e3f0',
                shadow_opacity: Number(design.idle?.shadow_opacity ?? design.shadow_opacity ?? 12),
            },
            scroll: {
                background_color: design.scroll?.background_color ?? design.background_color ?? '#ffffff',
                text_color: design.scroll?.text_color ?? design.text_color ?? '#111827',
                border_color: design.scroll?.border_color ?? design.border_color ?? '#cbd5e1',
                shadow_opacity: Number(design.scroll?.shadow_opacity ?? 18),
            },
        }
    })(),
}))

const navStyle = computed(() => {
    const design = normalizedNavbar.value.design
    const stateDesign = isScrolled.value ? design.scroll : design.idle
    const alpha = Math.max(0, Math.min(40, stateDesign.shadow_opacity)) / 100

    return {
        '--nav-bg': stateDesign.background_color,
        '--nav-text': stateDesign.text_color,
        '--nav-accent': design.accent_color,
        '--nav-dropdown-bg': design.dropdown_background_color,
        '--nav-dropdown-text': design.dropdown_text_color,
        '--nav-border': stateDesign.border_color,
        '--nav-radius': `${design.border_radius}px`,
        '--nav-pad-x': `${design.padding_x}px`,
        '--nav-pad-y': `${design.padding_y}px`,
        '--nav-shadow': `0 18px 50px rgba(15, 23, 42, ${alpha})`,
        '--nav-width': `${design.container_width}px`,
    }
})

const isAdminPreview = computed(() => String(page.url ?? '').startsWith('/admin/'))

function normalizePath(path) {
    if (! path) {
        return '#'
    }

    return String(path).startsWith('/') ? String(path) : `/${String(path).replace(/^\/+/, '')}`
}

function resolvePageUrl(slug) {
    return slug ? `/page/${slug}` : '#'
}

function toggleMobile() {
    mobileOpen.value = !mobileOpen.value
}

function closeMobile() {
    mobileOpen.value = false
}

function maybePreventNavigation(event) {
    if (isAdminPreview.value) {
        event.preventDefault()
    }
}

function handleScroll() {
    isScrolled.value = window.scrollY > 24
}

onMounted(() => {
    handleScroll()
    window.addEventListener('scroll', handleScroll, { passive: true })
})

onBeforeUnmount(() => {
    window.removeEventListener('scroll', handleScroll)
})
</script>

<template>
    <div
        class="universal-navbar"
        :class="[`universal-navbar--${normalizedNavbar.design.variant}`, { 'universal-navbar--scrolled': isScrolled }]"
        :style="navStyle"
    >
        <div class="universal-navbar__inner">
            <a class="universal-navbar__brand" :href="normalizedNavbar.brand_url" @click="closeMobile; maybePreventNavigation($event)">
                {{ normalizedNavbar.brand_text }}
            </a>

            <button class="universal-navbar__toggle" type="button" @click="toggleMobile">
                {{ mobileOpen ? 'Tutup' : 'Menu' }}
            </button>

            <nav class="universal-navbar__nav" :class="{ 'universal-navbar__nav--open': mobileOpen }">
                <div
                    v-for="(item, index) in normalizedNavbar.items"
                    :key="`nav-item-${index}`"
                    class="universal-navbar__item"
                >
                    <a class="universal-navbar__link" :href="resolvePageUrl(item.page_slug)" @click="closeMobile; maybePreventNavigation($event)">
                        {{ item.label }}
                    </a>

                    <div v-if="item.children?.length" class="universal-navbar__dropdown">
                        <a
                            v-for="(child, childIndex) in item.children"
                            :key="`nav-child-${index}-${childIndex}`"
                            class="universal-navbar__dropdown-link"
                            :href="resolvePageUrl(child.page_slug)"
                            @click="closeMobile; maybePreventNavigation($event)"
                        >
                            {{ child.label }}
                        </a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</template>

<style scoped>
.universal-navbar {
    position: sticky;
    top: 0;
    z-index: 40;
    padding: 1rem 1.25rem 0;
}

.universal-navbar__inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    width: min(100%, var(--nav-width));
    margin: 0 auto;
    padding: var(--nav-pad-y) var(--nav-pad-x);
    border: 1px solid var(--nav-border);
    border-radius: var(--nav-radius);
    color: var(--nav-text);
    box-shadow: var(--nav-shadow);
}

.universal-navbar--solid .universal-navbar__inner {
    background: var(--nav-bg);
}

.universal-navbar--glass .universal-navbar__inner {
    background: color-mix(in srgb, var(--nav-bg) 76%, transparent);
    backdrop-filter: blur(18px);
}

.universal-navbar--outline .universal-navbar__inner {
    background: transparent;
}

.universal-navbar__brand {
    color: var(--nav-text);
    text-decoration: none;
    font-weight: 800;
    font-size: 1rem;
    letter-spacing: 0.04em;
}

.universal-navbar__toggle {
    display: none;
    width: auto;
    padding: 0.6rem 0.9rem;
    border: 1px solid var(--nav-border);
    border-radius: 999px;
    background: transparent;
    color: var(--nav-text);
}

.universal-navbar__nav {
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

.universal-navbar__item {
    position: relative;
}

.universal-navbar__link,
.universal-navbar__dropdown-link {
    display: block;
    text-decoration: none;
    color: inherit;
    transition: color 0.2s ease, background-color 0.2s ease;
}

.universal-navbar__link {
    padding: 0.7rem 0.95rem;
    border-radius: 999px;
    font-weight: 600;
}

.universal-navbar__link:hover,
.universal-navbar__dropdown-link:hover {
    color: var(--nav-accent);
}

.universal-navbar__item:hover .universal-navbar__link {
    background: color-mix(in srgb, var(--nav-accent) 10%, transparent);
}

.universal-navbar__dropdown {
    position: absolute;
    top: calc(100% + 0.45rem);
    left: 0;
    min-width: 14rem;
    padding: 0.5rem;
    border: 1px solid var(--nav-border);
    border-radius: calc(var(--nav-radius) * 0.8);
    background: var(--nav-dropdown-bg);
    color: var(--nav-dropdown-text);
    box-shadow: var(--nav-shadow);
    opacity: 0;
    pointer-events: none;
    transform: translateY(8px);
    transition: opacity 0.18s ease, transform 0.18s ease;
}

.universal-navbar__item:hover .universal-navbar__dropdown {
    opacity: 1;
    pointer-events: auto;
    transform: translateY(0);
}

.universal-navbar__dropdown-link {
    padding: 0.7rem 0.8rem;
    border-radius: 0.85rem;
}

.universal-navbar__dropdown-link:hover {
    background: color-mix(in srgb, var(--nav-accent) 10%, var(--nav-dropdown-bg));
}

@media (max-width: 900px) {
    .universal-navbar__toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .universal-navbar__inner {
        flex-wrap: wrap;
    }

    .universal-navbar__nav {
        display: none;
        width: 100%;
        flex-direction: column;
        align-items: stretch;
        padding-top: 0.4rem;
    }

    .universal-navbar__nav--open {
        display: flex;
    }

    .universal-navbar__dropdown {
        position: static;
        opacity: 1;
        pointer-events: auto;
        transform: none;
        min-width: 0;
        margin-top: 0.45rem;
        box-shadow: none;
    }

    .universal-navbar__link {
        padding-inline: 0;
        border-radius: 0;
    }

    .universal-navbar__item:hover .universal-navbar__link {
        background: transparent;
    }
}
</style>
