<script setup>
import { useToast } from '@/composables/useToast'

const { toasts, dismiss } = useToast()

const icons = {
    success: '✓',
    error: '✕',
    info: 'ℹ',
    warning: '⚠',
}
</script>

<template>
    <Teleport to="body">
        <div class="toast-container" aria-live="polite">
            <TransitionGroup name="toast">
                <div
                    v-for="toast in toasts"
                    :key="toast.id"
                    :class="['toast', `toast--${toast.type}`, { 'toast--leaving': toast.leaving }]"
                    role="alert"
                >
                    <span class="toast__icon">{{ icons[toast.type] }}</span>
                    <span class="toast__message">{{ toast.message }}</span>
                    <button class="toast__close" type="button" aria-label="Tutup" @click="dismiss(toast.id)">✕</button>
                </div>
            </TransitionGroup>
        </div>
    </Teleport>
</template>

<style>
.toast-container {
    position: fixed;
    top: 1.25rem;
    right: 1.25rem;
    z-index: 9999;
    display: grid;
    gap: 0.65rem;
    pointer-events: none;
    max-width: 420px;
    width: 100%;
}

.toast {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.9rem 1rem;
    border-radius: 1rem;
    background: white;
    border: 1px solid #e2e8f0;
    box-shadow: 0 12px 40px rgba(15, 23, 42, 0.12);
    pointer-events: auto;
    backdrop-filter: blur(12px);
    animation: toast-in 0.35s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
}

.toast--leaving {
    animation: toast-out 0.3s ease forwards;
}

.toast--success {
    border-left: 4px solid #15803d;
}

.toast--error {
    border-left: 4px solid #dc2626;
}

.toast--info {
    border-left: 4px solid #2563eb;
}

.toast--warning {
    border-left: 4px solid #d97706;
}

.toast__icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 1.75rem;
    height: 1.75rem;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 800;
    flex-shrink: 0;
}

.toast--success .toast__icon {
    background: #dcfce7;
    color: #15803d;
}

.toast--error .toast__icon {
    background: #fee2e2;
    color: #dc2626;
}

.toast--info .toast__icon {
    background: #dbeafe;
    color: #2563eb;
}

.toast--warning .toast__icon {
    background: #fef3c7;
    color: #d97706;
}

.toast__message {
    flex: 1;
    font-size: 0.92rem;
    font-weight: 600;
    color: #1e293b;
    line-height: 1.4;
}

.toast__close {
    flex-shrink: 0;
    width: 1.6rem;
    height: 1.6rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 999px;
    background: transparent;
    color: #94a3b8;
    font-size: 0.75rem;
    cursor: pointer;
    padding: 0;
    transition: background 0.2s ease, color 0.2s ease;
}

.toast__close:hover {
    background: #f1f5f9;
    color: #475569;
}

@keyframes toast-in {
    from {
        opacity: 0;
        transform: translateX(40px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateX(0) scale(1);
    }
}

@keyframes toast-out {
    to {
        opacity: 0;
        transform: translateX(40px) scale(0.95);
    }
}

/* Vue TransitionGroup hooks */
.toast-enter-active {
    animation: toast-in 0.35s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
}

.toast-leave-active {
    animation: toast-out 0.3s ease forwards;
}

.toast-move {
    transition: transform 0.3s ease;
}
</style>
