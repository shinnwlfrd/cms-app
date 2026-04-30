<script setup>
import { reactive } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import AdminSidebarLayout from '@/Components/Layouts/AdminSidebarLayout.vue'

const props = defineProps({
    users: {
        type: Array,
        default: () => [],
    },
    pages: {
        type: Array,
        default: () => [],
    },
})

const createForm = useForm({
    name: '',
    email: '',
    password: '',
    role: 'editor',
    editable_page_ids: [],
})

const editForms = reactive(
    Object.fromEntries(
        props.users.map((user) => [user.id, useForm({
            name: user.name,
            email: user.email,
            password: '',
            role: user.role,
            editable_page_ids: [...(user.editable_page_ids ?? [])],
        })])
    )
)

function submitCreate() {
    createForm.post('/admin/users', {
        preserveScroll: true,
        onSuccess: () => createForm.reset('name', 'email', 'password', 'editable_page_ids'),
    })
}

function submitUpdate(userId) {
    editForms[userId].put(`/admin/users/${userId}`, {
        preserveScroll: true,
    })
}

function roleLabel(role) {
    return role === 'admin' ? 'Admin' : 'Editor'
}
</script>

<template>
    <Head title="Pengaturan User" />

    <AdminSidebarLayout title="Pengaturan User" eyebrow="Admin CMS">
        <div v-if="$page.props.flash?.success" class="flash flash--success">
            {{ $page.props.flash.success }}
        </div>

        <div class="editor-grid">
            <section class="card card--panel">
                <h2 class="section-title">Tambah User</h2>

                <div class="field-grid">
                    <label class="field">
                        <span class="field__label">Nama</span>
                        <input v-model="createForm.name" class="field__control" type="text">
                    </label>

                    <label class="field">
                        <span class="field__label">Email</span>
                        <input v-model="createForm.email" class="field__control" type="email">
                    </label>

                    <label class="field">
                        <span class="field__label">Password</span>
                        <input v-model="createForm.password" class="field__control" type="password">
                    </label>

                    <label class="field">
                        <span class="field__label">Role</span>
                        <select v-model="createForm.role" class="field__control">
                            <option value="admin">Admin</option>
                            <option value="editor">Editor</option>
                        </select>
                    </label>

                    <label v-if="createForm.role === 'editor'" class="field">
                        <span class="field__label">Halaman yang boleh diedit</span>
                        <select v-model="createForm.editable_page_ids" class="field__control field__control--multiselect" multiple>
                            <option v-for="page in pages" :key="page.id" :value="page.id">
                                {{ page.title }} ({{ page.slug }})
                            </option>
                        </select>
                    </label>
                </div>

                <button class="button button--primary" type="button" :disabled="createForm.processing" @click="submitCreate">
                    {{ createForm.processing ? 'Menyimpan...' : 'Tambah User' }}
                </button>
            </section>

            <section class="card card--panel">
                <h2 class="section-title">Daftar User</h2>

                <div class="user-list">
                    <article v-for="user in users" :key="user.id" class="user-card">
                        <div class="user-card__header">
                            <div>
                                <strong>{{ user.name }}</strong>
                                <p>{{ user.email }}</p>
                            </div>
                            <span class="status-pill" :class="`status-pill--${user.role}`">
                                {{ roleLabel(user.role) }}
                            </span>
                        </div>

                        <div class="field-grid">
                            <label class="field">
                                <span class="field__label">Nama</span>
                                <input v-model="editForms[user.id].name" class="field__control" type="text">
                            </label>

                            <label class="field">
                                <span class="field__label">Email</span>
                                <input v-model="editForms[user.id].email" class="field__control" type="email">
                            </label>

                            <label class="field">
                                <span class="field__label">Password baru</span>
                                <input v-model="editForms[user.id].password" class="field__control" type="password" placeholder="Kosongkan jika tidak diubah">
                            </label>

                            <label class="field">
                                <span class="field__label">Role</span>
                                <select v-model="editForms[user.id].role" class="field__control">
                                    <option value="admin">Admin</option>
                                    <option value="editor">Editor</option>
                                </select>
                            </label>

                            <label v-if="editForms[user.id].role === 'editor'" class="field">
                                <span class="field__label">Halaman yang boleh diedit</span>
                                <select v-model="editForms[user.id].editable_page_ids" class="field__control field__control--multiselect" multiple>
                                    <option v-for="page in pages" :key="`${user.id}-${page.id}`" :value="page.id">
                                        {{ page.title }} ({{ page.slug }})
                                    </option>
                                </select>
                            </label>
                        </div>

                        <button class="button button--primary" type="button" :disabled="editForms[user.id].processing" @click="submitUpdate(user.id)">
                            {{ editForms[user.id].processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                        </button>
                    </article>
                </div>
            </section>
        </div>
    </AdminSidebarLayout>
</template>

<style scoped>
.user-list {
    display: grid;
    gap: 1rem;
}

.user-card {
    display: grid;
    gap: 1rem;
    padding: 1rem;
    border: 1px solid var(--ui-border);
    border-radius: 1rem;
    background: white;
}

.user-card__header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
}

.user-card__header strong,
.user-card__header p {
    margin: 0;
}

.user-card__header p {
    margin-top: 0.25rem;
    color: var(--ui-muted);
}
</style>
