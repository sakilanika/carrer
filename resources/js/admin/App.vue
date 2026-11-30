<script setup>
import { CircleAlert, CircleCheck, Info, X } from '@lucide/vue';
import { toasts, dismiss } from './toast';
import { dialog, closeDialog } from './confirm';
import { useTheme } from '../composables/useTheme';

useTheme(); // applies the saved light/dark preference
const toastIcon = { success: CircleCheck, error: CircleAlert, info: Info };
const vFocus = { mounted: (el) => el.focus() };
</script>

<template>
    <RouterView />

    <!-- Toasts -->
    <div class="toasts" aria-live="polite">
        <TransitionGroup name="toast">
            <div v-for="t in toasts" :key="t.id" class="toast" :class="t.type">
                <component :is="toastIcon[t.type] ?? Info" :size="18" />
                <span>{{ t.message }}</span>
                <button type="button" aria-label="Dismiss" @click="dismiss(t.id)"><X :size="14" /></button>
            </div>
        </TransitionGroup>
    </div>

    <!-- Confirm dialog -->
    <Transition name="modal">
        <div v-if="dialog.open" class="backdrop" @click.self="closeDialog(false)" @keydown.esc="closeDialog(false)">
            <div class="modal card" role="alertdialog" aria-modal="true" :aria-label="dialog.title">
                <span class="m-icon" :class="{ danger: dialog.danger }"><CircleAlert :size="22" /></span>
                <h3>{{ dialog.title }}</h3>
                <p v-if="dialog.message">{{ dialog.message }}</p>
                <div class="m-actions">
                    <button type="button" class="btn" @click="closeDialog(false)">Cancel</button>
                    <button
                        v-focus
                        type="button"
                        class="btn"
                        :class="dialog.danger ? 'btn-confirm-danger' : 'btn-primary'"
                        @click="closeDialog(true)"
                    >
                        {{ dialog.confirmLabel }}
                    </button>
                </div>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
.toasts {
    position: fixed;
    z-index: 100;
    right: 20px;
    bottom: 20px;
    display: grid;
    gap: 8px;
    width: min(380px, calc(100vw - 40px));
}

.toast {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 12px 12px 14px;
    border: 1px solid var(--line);
    border-left: 4px solid var(--accent);
    border-radius: 14px;
    background: var(--surface-solid);
    box-shadow: 0 20px 40px -18px rgba(9, 20, 16, 0.45);
    font-size: 0.9rem;
    font-weight: 600;
}

.toast > svg {
    flex: 0 0 auto;
    color: var(--accent);
}

.toast.error {
    border-left-color: var(--danger);
}

.toast.error > svg {
    color: var(--danger);
}

.toast span {
    flex: 1;
}

.toast button {
    display: grid;
    width: 26px;
    height: 26px;
    place-items: center;
    border: 0;
    border-radius: 8px;
    background: none;
    color: var(--muted);
    cursor: pointer;
}

.toast button:hover {
    background: var(--surface-2);
}

.toast-enter-active,
.toast-leave-active {
    transition:
        opacity 0.25s,
        transform 0.35s var(--ease-spring);
}

.toast-enter-from {
    opacity: 0;
    transform: translateX(40px);
}

.toast-leave-to {
    opacity: 0;
    transform: translateY(10px) scale(0.95);
}

.backdrop {
    position: fixed;
    z-index: 90;
    inset: 0;
    display: grid;
    place-items: center;
    padding: 20px;
    background: rgba(4, 12, 9, 0.55);
    backdrop-filter: blur(4px);
}

.modal {
    width: min(420px, 100%);
    padding: 26px;
    text-align: center;
}

.m-icon {
    display: inline-grid;
    width: 52px;
    height: 52px;
    place-items: center;
    border-radius: 16px;
    background: var(--accent-soft);
    color: var(--accent);
}

.m-icon.danger {
    background: rgba(239, 68, 68, 0.12);
    color: var(--danger);
}

.modal h3 {
    margin-top: 16px;
    font-family: var(--font-display);
    font-size: 1.15rem;
}

.modal p {
    margin-top: 8px;
    color: var(--muted);
    line-height: 1.6;
}

.m-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 22px;
}

.btn-confirm-danger {
    border-color: transparent;
    background: var(--danger);
    color: #fff;
}

.btn-confirm-danger:hover:not(:disabled) {
    border-color: transparent;
    background: #dc2626;
    color: #fff;
}

.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.2s;
}

.modal-enter-active .modal,
.modal-leave-active .modal {
    transition: transform 0.3s var(--ease-spring);
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

.modal-enter-from .modal {
    transform: scale(0.92);
}
</style>
