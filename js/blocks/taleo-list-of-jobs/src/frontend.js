import './style.scss';
import { createElement, createRoot} from '@wordpress/element';
import {
    ApiProvider
} from "@gamma/wpApi/ApiProvider";
import { JobsBlockInner } from "./components/JobsBlockInner";

function JobsBlock() {
    return (
        <ApiProvider nonce={gammaWpApiSettings.nonce} baseUrl="gamma-taleo/v1">
            <JobsBlockInner />
        </ApiProvider>
    );
}


document.addEventListener('DOMContentLoaded', () => {
    document
        .querySelectorAll('.gamma-taleo-jobs-block')
        .forEach((container) => {
            const root = createRoot(container);
            root.render(createElement(JobsBlock));
        });
});
