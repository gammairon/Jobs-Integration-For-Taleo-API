import apiFetch from '@wordpress/api-fetch';

export class ApiClient {
    constructor({ baseUrl = '', nonce = null } = {}) {
        this.baseUrl = baseUrl;
        this.nonce = nonce;
        this.middleware = [];
    }

    use(fn) {
        this.middleware.push(fn);
    }

    async request(path, options = {}) {
        const headers = options.headers || {};
        if (this.nonce) headers['X-WP-Nonce'] = this.nonce;

        let finalFn = async () =>
            apiFetch({ path: `${this.baseUrl}${path}`, ...options, headers });

        // middleware
        for (const mw of [...this.middleware].reverse()) {
            const next = finalFn;
            finalFn = () => mw({ path, options, next });
        }

        return finalFn();
    }

    get(path, options = {}) {
        return this.request(path, { method: 'GET', ...options });
    }

    post(path, body, options = {}) {
        return this.request(path, {
            method: 'POST',
            body: JSON.stringify(body),
            headers: { 'Content-Type': 'application/json', ...options.headers },
            ...options,
        });
    }
}
