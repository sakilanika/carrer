import { reactive } from 'vue';
import { api } from './api';

export const counters = reactive({ unread: 0 });

export async function refreshUnread() {
    try {
        const { unread } = await api.get('inquiries?filter=unread');
        counters.unread = unread;
    } catch {
        /* ignore: layout badge is best-effort */
    }
}
