import { TextControl } from "@wordpress/components";
import { useFormContext, Controller  } from "react-hook-form";
import FormFieldNotice from "./FormFieldNotice";
import { clsx } from 'clsx';

export default function ValidatedInputControl({ name, onHelpClick, ...props }) {
    const {
        control,
        formState: { errors },
    } = useFormContext();

    const error = errors[name]?.message;

    return (
        <div style={{ marginBottom: "20px" }}>
            <Controller
                name={name}
                control={control}
                render={({ field }) => (
                    <TextControl
                        {...field} // value, onChange, onBlur
                        {...props}
                        className={clsx(props.className, error && 'gamma-input-error')}
                        help={<FormFieldNotice type="error" errorMsg={error} onButtonClick={onHelpClick}  />}
                    />
                )}
            />
        </div>
    );
}
