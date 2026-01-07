<?php
/**
 * Plugin Name: Jobs Integration For Taleo API
 * Description: Integration with Taleo Business Edition API for posting vacancies.
 * Version: 1.0.0
 * Author: Artem Kostrikov <gammaironak@gmail.com>
 * Requires at least: 6.8
 * Tested up to: 6.8
 * Requires PHP: 8.0
 * License: GPLv2 or later
 * Author URI: https://gamma-iron.com.ua/
 * Text Domain: gammairon-jobs-for-taleo
 */



if (!defined('ABSPATH')){

    die('No direct access allowed'); // Exit if accessed directly

}



//Constants
define('GAMMA_JFT_VERSION', '1.0.0');

define('GAMMA_JFT_PATH', plugin_dir_path(__FILE__));
define('GAMMA_JFT_VIEW_PATH', GAMMA_JFT_PATH . 'gamma_jft/views/');
define('GAMMA_JFT_BLOCKS_PATH', GAMMA_JFT_PATH . 'js/blocks');

define('GAMMA_JFT_PLUGIN_NAME', 'jobs-integration-for-taleo-api');
define('GAMMA_JFT_SETTINGS_NAME', 'gamma_jft_settings');

define('GAMMA_JFT_URL', plugin_dir_url(__FILE__));

define('GAMMA_JFT_TEST', false);
define('GAMMA_JFT_ENABLE_LOG', false);

//autoloader
require_once GAMMA_JFT_PATH . 'autoloader.php';

final class JobsIntegrationForTaleoApi
{

    public function __construct()
    {
        /** Function that is executed when plugin is activated. **/

        register_activation_hook(__FILE__, [$this, 'activate']);

        register_deactivation_hook(__FILE__, [__CLASS__, 'deactivate']);

        register_uninstall_hook(__FILE__, [__CLASS__, 'uninstall']);

        (new \gamma_jft\Gamma())->run();
    }


    public function activate(): void
    {
        \gamma_jft\front\CustomPageRegister::doRewrite();

        flush_rewrite_rules();
    }

    public static function deactivate(): void
    {
        delete_option('rewrite_rules');
    }

    public static function uninstall(): void
    {
        //Delete options
        delete_option(GAMMA_JFT_SETTINGS_NAME);
    }

}

new JobsIntegrationForTaleoApi();
