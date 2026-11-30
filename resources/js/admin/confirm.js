import { reactive } from 'vue';

// Promise-based confirm dialog: `if (await confirm({...})) { ... }`
export const dialog = reactive({ open: false, title: '', message: '', confirmLabel: 'Confirm', danger: false, resolve: null });

export function confirm({ title, message = '', confirmLabel = 'Confirm', danger = false }) {
    return new Promise((resolve) => {
        Object.assign(dialog, { open: true, title, message, confirmLabel, danger, resolve });
    });
}

export function closeDialog(result) {
    dialog.resolve?.(result);
    Object.assign(dialog, { open: false, resolve: null });
}
