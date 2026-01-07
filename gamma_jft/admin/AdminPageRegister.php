<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 30.08.2025
 */

namespace gamma_jft\admin;

use gamma_jft\View;

class AdminPageRegister
{

    public function __construct()
    {
        add_action('admin_menu', [$this, 'adminMenu']);

    }

    public function adminMenu(): void
    {
        add_menu_page(
            __('Settings For Taleo API', 'gammairon-jobs-for-taleo'),
            __('Jobs Integration For Taleo API', 'gammairon-jobs-for-taleo'),
            'manage_options',
            GAMMA_JFT_PLUGIN_NAME,
            [$this, 'renderSettingsPage'],
            'dashicons-admin-generic'
        );
    }

    public function renderSettingsPage(): void
    {
        View::render('admin-settings-page');
    }

}
