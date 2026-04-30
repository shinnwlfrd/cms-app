import { ref, watch, onMounted, onUnmounted } from 'vue'

/**
 * useAutosave — Simpan draft otomatis ke localStorage setiap interval tertentu.
 *
 * @param {string} key - Kunci unik di localStorage (misal 'cms-autosave-new' atau 'cms-autosave-42')
 * @param {import('vue').Ref|Function} source - Reactive data atau getter function yang menghasilkan data untuk disimpan
 * @param {Object} options
 * @param {number} options.interval - Interval autosave dalam ms (default 30000)
 * @param {number|null} options.serverTimestamp - Timestamp terakhir tersimpan di server (epoch ms)
 */
export function useAutosave(key, source, options = {}) {
    const interval = options.interval ?? 30000
    const serverTimestamp = options.serverTimestamp ?? null

    const lastSavedAt = ref(null)
    const hasDraft = ref(false)
    const draftIsNewer = ref(false)

    let timerId = null

    function getStorageKey() {
        return `cms-autosave-${key}`
    }

    function getData() {
        if (typeof source === 'function') {
            return source()
        }
        return source.value
    }

    function saveDraft() {
        try {
            const payload = {
                data: JSON.parse(JSON.stringify(getData())),
                savedAt: Date.now(),
            }
            localStorage.setItem(getStorageKey(), JSON.stringify(payload))
            lastSavedAt.value = payload.savedAt
            hasDraft.value = true
        } catch {
            // localStorage penuh atau error lainnya — abaikan
        }
    }

    function loadDraft() {
        try {
            const raw = localStorage.getItem(getStorageKey())
            if (!raw) return null

            const payload = JSON.parse(raw)
            return payload
        } catch {
            return null
        }
    }

    function clearDraft() {
        localStorage.removeItem(getStorageKey())
        hasDraft.value = false
        draftIsNewer.value = false
        lastSavedAt.value = null
    }

    function checkDraft() {
        const draft = loadDraft()
        if (!draft) {
            hasDraft.value = false
            draftIsNewer.value = false
            return
        }

        hasDraft.value = true
        lastSavedAt.value = draft.savedAt

        if (serverTimestamp && draft.savedAt > serverTimestamp) {
            draftIsNewer.value = true
        }
    }

    function getDraftData() {
        const draft = loadDraft()
        return draft?.data ?? null
    }

    function startAutoSave() {
        stopAutoSave()
        timerId = setInterval(saveDraft, interval)
    }

    function stopAutoSave() {
        if (timerId) {
            clearInterval(timerId)
            timerId = null
        }
    }

    onMounted(() => {
        checkDraft()
        startAutoSave()
    })

    onUnmounted(() => {
        stopAutoSave()
    })

    return {
        lastSavedAt,
        hasDraft,
        draftIsNewer,
        saveDraft,
        loadDraft,
        clearDraft,
        getDraftData,
        startAutoSave,
        stopAutoSave,
    }
}
