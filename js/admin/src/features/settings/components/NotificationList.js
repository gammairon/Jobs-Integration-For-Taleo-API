import { SnackbarList } from '@wordpress/components';

export function NotificationList({ notices, onRemove }) {
    return (
        <SnackbarList
            notices={notices}
            className="gamma-snackbar"
            onRemove={onRemove}
        />
    );
}
