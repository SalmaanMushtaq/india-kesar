const API_BASE = process.env.NEXT_PUBLIC_API_URL ?? "http://127.0.0.1:8000";

const TOKEN_KEY = "ik_admin_token";

export const tokenStore = {
    get: (): string | null =>
        typeof window !== "undefined" ? localStorage.getItem(TOKEN_KEY) : null,
    set: (t: string) => localStorage.setItem(TOKEN_KEY, t),
    clear: () => localStorage.removeItem(TOKEN_KEY),
};

function buildHeaders(token?: string): Record<string, string> {
    const t = token ?? tokenStore.get();
    return {
        "Content-Type": "application/json",
        ...(t ? { Authorization: `Bearer ${t}` } : {}),
    };
}

export const api = {
    get: (path: string, token?: string) =>
        fetch(`${API_BASE}${path}`, {
            headers: buildHeaders(token),
        }),

    post: (path: string, body: unknown, token?: string) =>
        fetch(`${API_BASE}${path}`, {
            method: "POST",
            headers: buildHeaders(token),
            body: JSON.stringify(body),
        }),

    put: (path: string, body: unknown, token?: string) =>
        fetch(`${API_BASE}${path}`, {
            method: "PUT",
            headers: buildHeaders(token),
            body: JSON.stringify(body),
        }),

    delete: (path: string, token?: string) =>
        fetch(`${API_BASE}${path}`, {
            method: "DELETE",
            headers: buildHeaders(token),
        }),
    postForm: (path: string, formData: FormData, token?: string) => {
        const t = token ?? tokenStore.get();
        return fetch(`${API_BASE}${path}`, {
            method: 'POST',
            headers: { ...(t ? { Authorization: `Bearer ${t}` } : {}) },
            body: formData,
        });
    },
};