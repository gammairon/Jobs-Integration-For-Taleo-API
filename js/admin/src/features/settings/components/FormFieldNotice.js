import clsx from "clsx";
import {
    Button
} from "@wordpress/components";

export default function FormFieldNotice({ type = "error", onButtonClick, errorMsg, ...props }) {

    return (
        <span {...props}>
            {
                errorMsg
                &&
                <span
                    className={clsx(
                        "gamma--indicator",
                        {
                            gamma_error: type === "error",
                            gamma_success: type === "success",
                            gamma_warning: type === "warning",
                            gamma_info: type === "info",
                        }
                    )}

                >

                    {errorMsg || "Error!"}
                </span>
            }

            <Button variant="link" onClick={onButtonClick}>Open for help</Button>
        </span>

    )
}
