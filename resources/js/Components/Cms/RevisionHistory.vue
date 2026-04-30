<script setup>
import { ref, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'
import { useToast } from '@/composables/useToast'

const props = defineProps({
    pageId: {
        type: [Number, String],
        required: true,
    },
})

const toast = useToast()
const revisions = ref([])
const loading = ref(false)
const showPanel = ref(false)

async function loadRevisions() {
    loading.value = true
    try {
        const response = await fetch(`/admin/pages/${props.pageId}/revisions`)
        const data = await response.json()
        revisions.value = data.revisions ?? []
    } catch {
        toast.error('Gagal memuat daftar revisi.')
    } finally {
        loading.value = false
    }
}

function togglePanel() {
    showPanel.value = !showPanel.value
    if (showPanel.value && revisions.value.length === 0) {
        loadRevisions()
    }
}

function rollback(revisionId) {
    if (!confirm('Yakin ingin mengembalikan halaman ke revisi ini? Perubahan saat ini akan disimpan sebagai revisi baru.')) {
        return
    }

    router.post(`/admin/pages/${props.pageId}/revisions/${revisionId}/rollback`, {}, {
        onSuccess: () => {
            toast.success('Halaman berhasil dikembalikan ke revisi sebelumnya.')
            showPanel.value = false
        },
        onError: () => {
            toast.error('Gagal melakukan rollback.')
        },
    })
}

function formatDate(isoString) {
    const date = new Date(isoString)
    return date.toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    })
}
</script>

<template>
    <div class="revision-panel">
        <button class="button button--ghost" type="button" @click="togglePanel">
            {{ showPanel ? 'Tutup Riwayat' : 'Riwayat Revisi' }}
        </button>

        <div v-if="showPanel" class="revision-list">
            <div class="revision-list__header">
                <h3 class="revision-list__title">Riwayat Revisi</h3>
                <button class="revision-list__refresh" type="button" @click="loadRevisions">↻ Muat ulang</button>
            </div>

            <div v-if="loading" class="revision-list__loading">Memuat revisi...</div>

            <div v-else-if="revisions.length === 0" class="revision-list__empty">
                Belum ada revisi tersimpan.
            </div>

            <ul v-else class="revision-list__items">
                <li v-for="revision in revisions" :key="revision.id" class="revision-item">
                    <div class="revision-item__info">
                        <span class="revision-item__date">{{ formatDate(revision.created_at) }}</span>
                        <span class="revision-item__user">oleh {{ revision.user_name }}</span>
                    </div>
                    <button class="button button--ghost revision-item__action" type="button" @click="rollback(revision.id)">
                        Kembalikan
                    </button>
                </li>
            </ul>
        </div>
    </div>
</template>

<style scoped>
.revision-panel {
    display: grid;
    gap: 0.75rem;
}

.revision-list {
    padding: 1rem;
    border: 1px solid var(--ui-border);
    border-radius: 1rem;
    background: white;
}

.revision-list__header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
}

.revision-list__title {
    margin: 0;
    font-size: 1rem;
    font-weight: 700;
}

.revision-list__refresh {
    background: none;
    border: none;
    color: var(--color-primary);
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    padding: 0.25rem 0.5rem;
    border-radius: 0.5rem;
    transition: background 0.15s ease;
}

.revision-list__refresh:hover {
    background: color-mix(in srgb, var(--color-primary) 8%, white);
}

.revision-list__loading,
.revision-list__empty {
    padding: 1.5rem;
    text-align: center;
    color: var(--ui-muted);
    font-size: 0.9rem;
}

.revision-list__items {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    gap: 0.35rem;
    max-height: 320px;
    overflow-y: auto;
}

.revision-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.7rem 0.85rem;
    border-radius: 0.75rem;
    background: var(--ui-soft);
    transition: background 0.15s ease;
}

.revision-item:hover {
    background: color-mix(in srgb, var(--ui-bg) 80%, white);
}

.revision-item__info {
    display: flex;
    flex-direction: column;
    gap: 0.15rem;
}

.revision-item__date {
    font-size: 0.88rem;
    font-weight: 600;
    color: var(--color-text);
}

.revision-item__user {
    font-size: 0.78rem;
    color: var(--ui-muted);
}

.revision-item__action {
    padding: 0.4rem 0.75rem;
    font-size: 0.8rem;
}
</style>
