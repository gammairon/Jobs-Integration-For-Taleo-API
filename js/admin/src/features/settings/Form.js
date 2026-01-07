import {z} from "zod";
import ValidatedInputControl from "./components/ValidatedInputControl";
import {
    ApiUrlHelper,
    ApiCwsHelper,
    ApiOrgCodeHelper,
    ApiPasswordHelper,
    ApiUsernameHelper
} from "./components/inputHelpers";
import { NotificationList } from "./components/NotificationList";
import {useNotifications} from "../../hooks/useNotifications";
import {Button, Modal} from "@wordpress/components";
import {FormProvider, useForm} from "react-hook-form";
import useHelpModal from "../../hooks/useHelpModal";
import {zodResolver} from "@hookform/resolvers/zod";
import {
    useEffect,
    useState
} from "@wordpress/element";
import CheckButton from "./components/CheckButton";
import { useApi } from '@gamma/wpApi/ApiProvider';




const schema = z.object({
    hostUrl: z.url(),
    userName: z.string().trim().min(1),
    password: z.string().trim().min(1),
    orgCode: z.string().trim().min(1),
    cws: z.coerce.number().int().min(0, { message: "There must be a number ≥ 0" }),
});

const inputsMap = [
    {
        name: 'hostUrl',
        type: 'text',
        label: 'API URL',
        helperComponent: ApiUrlHelper,
        placeholder: 'API URL',
    },
    {
        name: 'userName',
        type: 'text',
        label: 'API Username',
        helperComponent: ApiUsernameHelper,
        placeholder: 'API Username',
    },
    {
        name: 'password',
        type: 'password',
        label: 'API Password',
        helperComponent: ApiPasswordHelper,
        placeholder: '',
    },
    {
        name: 'orgCode',
        type: 'text',
        label: 'API Organization Code',
        helperComponent: ApiOrgCodeHelper,
        placeholder: 'API Organization Code',
    },
    {
        name: 'cws',
        type: 'number',
        label: 'API CWS ID',
        helperComponent: ApiCwsHelper,
        placeholder: 'Default: 0',
    }
]

export default function Form(){


    const {helpModal, closeHelpModal, openHelpModal} = useHelpModal();

    const api = useApi();

    const { notices, addNotice, removeNotice } = useNotifications();

    const methods = useForm({
        resolver: zodResolver(schema),
        defaultValues:  {
            cws: 0
        },
        mode: "onBlur",
        reValidateMode: "onSubmit"
    });

    const { handleSubmit, reset, formState: { isSubmitting } } = methods;


    useEffect(() => {
        const fetchSettings = async () => {
            try {
                const response = await api.get('/settings');

                reset(response.data);

            } catch (e) {
                //console.error(e)
                addNotice('Fetch Settings Error!', {className: 'error'})
            }
        };

        fetchSettings();
    }, [api, reset]);


    const onSubmit = async (data) => {

        //Save settings
        try {
            const response = await api.post('/settings', data)
            reset(response.data);
            addNotice(response.message, {className: 'success'})

        } catch (e) {
            addNotice('Settings saved error!', {className: 'error'})
        }

    };


    const inputs = inputsMap.map((field) => {
        const HelperComponent = field.helperComponent;

        return (
            <ValidatedInputControl
                key={field.name}
                name={field.name}
                type={field.type}
                label={field.label}
                placeholder={field.placeholder}
                onHelpClick={() => openHelpModal(<HelperComponent />)}
            />
        )
    })



    /*if (loading) return <p>Загрузка...</p>;*/

    return(
        <>
            <NotificationList notices={notices} onRemove={removeNotice} />

            <FormProvider {...methods}>
                <form onSubmit={handleSubmit(onSubmit)} >
                    {inputs}
                    <div className="gamma-button-group">
                        <Button type="submit" variant="primary" isBusy={isSubmitting} disabled={isSubmitting}>
                            Save Settings
                        </Button>
                        <CheckButton disabled={isSubmitting} />
                    </div>

                </form>
            </FormProvider>

            {helpModal.isOpen && (
                <Modal
                    title="Help"
                    onRequestClose={ closeHelpModal  }
                >
                    {helpModal.content}
                    <hr/>
                    <Button variant="secondary" onClick={closeHelpModal}>
                        Close
                    </Button>
                </Modal>
            )}
        </>
    );

}
