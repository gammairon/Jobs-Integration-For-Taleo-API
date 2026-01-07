<?php

/**
 * @author Artem <gammaironak@gmail.com>
 * @date 29.08.2025
 */

namespace gamma_jft;
use Exception;

class AssetRegister
{

    public function __construct()
    {
        add_action( 'enqueue_block_assets', [$this, 'register']);

        add_action('admin_enqueue_scripts', [$this, 'adminRegister']);
    }

    public function register(): void
    {
       $this->setLocalizeScript(GAMMA_JFT_PLUGIN_NAME . '-taleo-list-of-jobs-view-script');
    }

    /**
     * @param string $hook
     * @return void
     * @throws Exception
     */
    public function adminRegister(string $hook ): void
    {

        if ($hook !== 'toplevel_page_' . GAMMA_JFT_PLUGIN_NAME)
            return;


        $jsData = self::getAssetData('js/admin/build/admin.asset.php');


        wp_enqueue_script(
            'gamma-taleo-admin-js',
            GAMMA_JFT_URL.'js/admin/build/admin.js',
            $jsData['dependencies'],
            $jsData['version'],
            true
        );


        $this->setLocalizeScript('gamma-taleo-admin-js');

        wp_enqueue_style(
            'gamma-taleo-admin-style',
            GAMMA_JFT_URL.'js/admin/build/admin.css',
            ['wp-components'],
            $jsData['version']
        );
    }

    private function setLocalizeScript(string $handle): void
    {

        wp_localize_script(
            $handle,
            'gammaWpApiSettings',
            [
                'nonce' => wp_create_nonce('wp_rest')
            ]
        );

    }

    /**
     * @param string $patch
     * @return array
     * @throws Exception
     */
    public static function getAssetData(string $patch): array
    {
        $pathToData = GAMMA_JFT_PATH . $patch;

        if (!file_exists($pathToData))
            throw new Exception(sprintf('Asset file "%s" does not exist.', esc_html($pathToData)));

        $assetData = include $pathToData;

        if (! is_array($assetData)) {
            throw new Exception(sprintf('Asset file "%s" did not return an array.', esc_html($pathToData)));
        }

        $dependencies = $assetData['dependencies'] ?? [];
        $version      = $assetData['version'] ?? GAMMA_JFT_VERSION;

        if (! is_array($dependencies)) {
            throw new Exception(sprintf('Invalid dependencies format in "%s".', esc_html($pathToData)));
        }

        return [
            'dependencies' => $dependencies,
            'version'      => $version,
        ];
    }
}

