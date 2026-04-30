<script setup>
import { computed } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import AdminSidebarLayout from '@/Components/Layouts/AdminSidebarLayout.vue'

defineProps({
    pages: Object,
})

const page = usePage()
const canCreatePages = computed(() => page.props.auth?.user?.role !== 'editor')

function destroyPage(id) {
    if (window.confirm('Hapus halaman ini?')) {
        router.delete(`/admin/pages/${id}`)
    }
}

function statusLabel(status) {
    return status === 'published' ? 'Dipublikasikan' : 'Draft'
}

function pageTypeLabel(pageType) {
    return pageType === 'data' ? 'Data Page' : 'Builder Page'
}

function visibilityLabel(visibility) {
    if (visibility === 'private') {
        return 'Private'
    }

    if (visibility === 'role-based') {
        return 'Role-Based'
    }

    return 'Public'
}

function formatUpdatedAt(value) {
    if (!value) {
        return '-'
    }

    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(new Date(value))
}
</script>

<template>
    <AdminSidebarLayout title="Halaman" eyebrow="Admin CMS">
        <template #header-actions>
            <Link v-if="canCreatePages" class="button button--primary" href="/admin/pages/create">+ Halaman Baru</Link>
        </template>

        <div v-if="$page.props.flash?.success" class="flash flash--success">
            {{ $page.props.flash.success }}
        </div>

        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Tipe</th>
                        <th>Visibilitas</th>
                        <th>Diperbarui</th>
                        <th class="table__actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="page in pages.data" :key="page.id">
                        <td>{{ page.title }}</td>
                        <td>{{ page.slug }}</td>
                        <td>
                            <span class="status-pill" :class="`status-pill--${page.status}`">
                                {{ statusLabel(page.status) }}
                            </span>
                        </td>
                        <td>
                            <span class="status-pill" :class="`status-pill--${page.page_type}`">
                                {{ pageTypeLabel(page.page_type) }}
                            </span>
                        </td>
                        <td>
                            <span class="status-pill" :class="`status-pill--${page.visibility}`">
                                {{ visibilityLabel(page.visibility) }}
                            </span>
                        </td>
                        <td>{{ formatUpdatedAt(page.updated_at) }}</td>
                        <td class="table__actions">
                            <div class="table__action-group">
                                <Link v-if="page.status === 'published'" class="button button--ghost" :href="`/page/${page.slug}`">Lihat</Link>
                                <Link class="button button--ghost" :href="`/admin/pages/${page.id}/edit`">Edit</Link>
                                <button class="button button--ghost-danger" type="button" @click="destroyPage(page.id)">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="pages.data.length === 0">
                        <td colspan="7" class="table__empty">Belum ada halaman.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav v-if="pages.links?.length" class="pagination">
            <template v-for="link in pages.links" :key="link.label">
                <Link
                    v-if="link.url"
                    class="pagination__link"
                    :class="{ 'pagination__link--active': link.active }"
                    :href="link.url"
                    v-html="link.label"
                />
                <span v-else class="pagination__link pagination__link--disabled" v-html="link.label" />
            </template>
        </nav>
    </AdminSidebarLayout>
</template>
