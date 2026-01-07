import { useState } from '@wordpress/element';

export default function useHelpModal(){
    const defData = {
        isOpen: false,
        content: null
    }

    const [helpModal, setHelpModal] = useState(defData);

    const openHelpModal = (modalContent) => {
        setHelpModal({
            isOpen: true,
            content: modalContent
        } );
    };

    const closeHelpModal = () => {
        setHelpModal( defData );
    };

    return {
        helpModal,
        openHelpModal,
        closeHelpModal
    }
}
