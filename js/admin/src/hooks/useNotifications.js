import { useState, useCallback } from '@wordpress/element';

export function useNotifications() {
    const [notices, setNotices] = useState([]);

    const addNotice = useCallback((message, options = {}) => {

        const id = Date.now().toString();

        const notice = {
            id,
            content: message,
            explicitDismiss: true,
            ...options,
        };

        setNotices(prev => [...prev, notice]);

        // remove
        setTimeout(() => {
            setNotices(prev => prev.filter(n => n.id !== id));
        }, options.timeout || 10000);
    }, [setNotices]);

    const removeNotice = useCallback((noticeId) => {
        setNotices(prev => prev.filter(n => n.id !== noticeId));
    }, [setNotices]);

    return { notices, addNotice, removeNotice };
}
