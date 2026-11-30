import { reactive } from 'vue';
import { api } from './api';

export const auth = reactive({ user: null, ready: false });

export async function loadUser() {
    try {
        const { user } = await api.get('me');
        auth.user = user;
    } catch {
        auth.user = null;
    }
    auth.ready = true;
    return auth.user;
}

export async function login(credentials) {
    const { user } = await api.post('login', credentials);
    auth.user = user;
    return user;
}

export async function logout() {
    await api.post('logout');
    auth.user = null;
}
