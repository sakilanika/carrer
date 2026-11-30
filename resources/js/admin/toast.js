import { reactive } from 'vue';

export const toasts = reactive([]);
let id = 0;

export function toast(message, type = 'success', timeout = 3500) {
    const item = { id: ++id, message, type };
    toasts.push(item);
    setTimeout(() => dismiss(item.id), timeout);
}

export function dismiss(itemId) {
    const index = toasts.findIndex((t) => t.id === itemId);
    if (index !== -1) toasts.splice(index, 1);
}
