<script setup>
import { computed, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const props = defineProps({
    title: {
        type: String,
        default: '',
    },
    eyebrow: {
        type: String,
        default: 'Admin CMS',
    },
})

const page = usePage()
const currentUser = computed(() => page.props.auth?.user ?? null)
const sidebarOpen = ref(true)

const navItems = computed(() => {
    const items = [
        { label: 'Halaman', href: '/admin/pages' },
    ]

    if (currentUser.value?.role !== 'editor') {
        items.push(
            { label: 'Buat Halaman', href: '/admin/pages/create' },
            { label: 'Pengaturan Tema', href: '/admin/theme' },
            { label: 'Pengaturan User', href: '/admin/users' },
        )
    }

    return items
})

const currentPath = computed(() => page.url?.split('?')[0] ?? '')

function isActive(href) {
    if (href === '/admin/pages') {
        return currentPath.value === href
    }

    return currentPath.value.startsWith(href)
}

function toggleSidebar() {
    sidebarOpen.value = !sidebarOpen.value
}
</script>

<template>
    <div class="admin-layout" :class="{ 'admin-layout--sidebar-collapsed': !sidebarOpen }">
        <aside class="admin-sidebar" :class="{ 'admin-sidebar--collapsed': !sidebarOpen }">
            <div class="admin-sidebar__brand">
                <div>
                    <p class="admin-sidebar__eyebrow">CMS</p>
                    <strong>Admin Panel</strong>
                </div>
                <button
                    class="admin-sidebar__toggle"
                    type="button"
                    :aria-label="sidebarOpen ? 'Tutup navigasi' : 'Buka navigasi'"
                    @click="toggleSidebar"
                >
                    <svg v-if="sidebarOpen" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M15 6l-6 6 6 6" />
                    </svg>
                    <svg v-else viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9 6l6 6-6 6" />
                    </svg>
                </button>
            </div>

            <nav class="admin-sidebar__nav">
                <Link
                    v-for="item in navItems"
                    :key="item.href"
                    class="admin-sidebar__link"
                    :class="{ 'admin-sidebar__link--active': isActive(item.href) }"
                    :href="item.href"
                >
                    {{ item.label }}
                </Link>
            </nav>
        </aside>

        <div class="admin-layout__content">
            <button
                v-if="!sidebarOpen"
                class="admin-layout__open-sidebar"
                type="button"
                aria-label="Buka navigasi"
                @click="toggleSidebar"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>

            <header class="admin-header">
                <div>
                    <p class="admin-header__eyebrow">{{ eyebrow }}</p>
                    <h1>{{ title }}</h1>
                </div>

                <div class="admin-header__actions">
                    <slot name="header-actions" />
                </div>
            </header>

            <slot />
        </div>
    </div>
</template>
