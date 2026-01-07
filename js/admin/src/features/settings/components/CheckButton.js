import { Button } from "@wordpress/components";
import { useApi } from '@gamma/wpApi/ApiProvider';
import clsx from "clsx";
import {
    useState
} from "@wordpress/element";
import {
    cancelCircleFilled,
    published,
    rotateRight,
    help
} from "@wordpress/icons";

export default function CheckButton({ ...props }){

    const [status, setStatus] = useState("idle");

    const api = useApi();

    const statusMap = {
        idle: {
            icon: help,
            text: "Check Connection"
        },
        loading: {
            icon: rotateRight,
            text: "Checking..."
        },
        success: {
            icon: published,
            text: "Connected"
        },
        error: {
            icon: cancelCircleFilled,
            text: "Connection Failed"
        }
    };

    const checkConnection = async () => {
        setStatus("loading");
        try {
            const response = await api.get('/settings/check-connection');

            response.success ? setStatus('success') : setStatus("error");

        } catch {
            setStatus("error");
        }
    }

    return (
        <Button
            type="button"
            variant="secondary"
            iconPosition="right"
            icon={statusMap[status].icon}
            onClick={checkConnection}
            className={clsx("gamma-check-button", status)}
            {...props}
        >
            {statusMap[status].text}
        </Button>
    );
}
