<script setup>
import { Link, router } from '@inertiajs/vue3'

defineProps({
    pages: Object,
})

function destroyPage(id) {
    if (window.confirm('Hapus halaman ini?')) {
        router.delete(`/admin/pages/${id}`)
    }
}

function statusLabel(status) {
    return status === 'published' ? 'Published' : 'Draft'
}
</script>

<template>
    <div class="admin-shell">
        <header class="admin-header">
            <div>
                <p class="admin-header__eyebrow">CMS Admin</p>
                <h1>Pages</h1>
            </div>

            <div class="admin-header__actions">
                <Link class="button button--ghost" href="/admin/theme">Theme Settings</Link>
                <Link class="button button--primary" href="/admin/pages/create">+ New Page</Link>
            </div>
        </header>

        <div v-if="$page.props.flash?.success" class="flash flash--success">
            {{ $page.props.flash.success }}
        </div>

        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th class="table__actions">Actions</th>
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
                        <td>{{ page.updated_at }}</td>
                        <td class="table__actions">
                            <div class="table__action-group">
                                <Link class="button button--ghost" :href="`/page/${page.slug}`">View</Link>
                                <Link class="button button--ghost" :href="`/admin/pages/${page.id}/edit`">Edit</Link>
                                <button class="button button--ghost-danger" type="button" @click="destroyPage(page.id)">Delete</button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="pages.data.length === 0">
                        <td colspan="5" class="table__empty">Belum ada halaman.</td>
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
    </div>
</template>
