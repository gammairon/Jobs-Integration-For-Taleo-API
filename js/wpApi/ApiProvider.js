import { createContext, useContext, useMemo } from '@wordpress/element';
import { ApiClient } from './ApiClient';

const ApiContext = createContext(null);

export function ApiProvider({ children, baseUrl, nonce }) {

    const client = useMemo(() => new ApiClient({ baseUrl, nonce }), [baseUrl, nonce]);

    return <ApiContext.Provider value={client}>{children}</ApiContext.Provider>;
}

export function useApi() {
    const client = useContext(ApiContext);

    if (!client) {
        throw new Error('useApi must be used within an ApiProvider');
    }

    return client;
}
