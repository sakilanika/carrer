// Tiny JSON client for the Laravel admin API (session + CSRF).
let csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

export const setCsrf = (token) => {
    if (token) csrf = token;
};

export class ApiError extends Error {
    constructor(message, status, errors = {}) {
        super(message);
        this.status = status;
        this.errors = errors;
    }
}

let onUnauthorized = () => {};
export const handleUnauthorized = (fn) => (onUnauthorized = fn);

async function request(method, url, body) {
    const isForm = body instanceof FormData;
    const res = await fetch(`/admin/api/${url}`, {
        method,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrf,
            'X-Requested-With': 'XMLHttpRequest',
            ...(body && !isForm ? { 'Content-Type': 'application/json' } : {}),
        },
        body: body ? (isForm ? body : JSON.stringify(body)) : undefined,
    });

    const data = res.status === 204 ? null : await res.json().catch(() => null);

    if (!res.ok) {
        if (res.status === 401) onUnauthorized();
        const message =
            res.status === 419
                ? 'Your session expired. Please refresh the page.'
                : res.status === 429
                  ? 'Too many attempts. Please wait a minute.'
                  : (data?.message ?? `Request failed (${res.status})`);
        throw new ApiError(message, res.status, data?.errors ?? {});
    }

    if (data?.csrf) setCsrf(data.csrf);
    return data;
}

export const api = {
    get: (url) => request('GET', url),
    post: (url, body) => request('POST', url, body),
    put: (url, body) => request('PUT', url, body),
    patch: (url, body) => request('PATCH', url, body),
    delete: (url) => request('DELETE', url),
    upload: (file) => {
        const fd = new FormData();
        fd.append('file', file);
        return request('POST', 'media', fd);
    },
};
