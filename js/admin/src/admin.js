import { createElement, createRoot } from '@wordpress/element';
import { ApiProvider } from '@gamma/wpApi/ApiProvider';
import {
    Card,
    CardBody
} from '@wordpress/components';

import './admin.scss';
import Form
    from "./features/settings/Form";


function Admin() {


    return (
        <ApiProvider nonce={gammaWpApiSettings.nonce} baseUrl="gamma-taleo/v1">
            <h1>Settings For Taleo API</h1>
            <div className="gamma-cards">
                <Card>
                    <CardBody>
                        <Form />
                    </CardBody>
                </Card>
                <Card>
                    <CardBody>
                        <h4>Support & Donations</h4>
                        <p>For support, please contact: <a href="mailto:gammaironak@gmail.com"><strong>gammaironak@gmail.com</strong></a> </p>
                        <h4>Description</h4>
                        <p><strong>Taleo Jobs Integration</strong> allows you to display open requisitions from <strong>Taleo Business Edition REST API</strong> directly on your WordPress site.</p>
                        <h4>Data Mapping</h4>
                        <p>The <strong>Categories</strong> field in the plugin is mapped to the <strong>ServiceOffering</strong> field from the Taleo API.</p>
                        <p>This enables filtering and display of jobs by categories without additional configuration.</p>
                    </CardBody>
                </Card>
            </div>

            <div className="gamma-footer">
                <Card>
                    <CardBody>
                        <h4>
                            Developed by <a href="https://gamma-iron.com.ua/">Artem Kostrikov</a>
                        </h4>
                    </CardBody>
                </Card>
            </div>
        </ApiProvider>
    );
}


const container = document.getElementById('gamma-taleo-admin');
const root = createRoot(container);
root.render(createElement(Admin));

