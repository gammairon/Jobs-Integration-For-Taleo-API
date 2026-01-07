<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 30.09.2025
 */

namespace gamma_jft\shortcodes;

use Exception;
use gamma_jft\AssetRegister;

class TaleoJobsShortcode extends BaseShortcode
{


    public function getShortcodeTag(): string
    {
        return 'taleo_jobs';
    }
    protected function getDefaultAtributes(): array
    {
        return [
            'title' => null,
            'description' => null
        ];
    }

    protected function getViewPath(): string
    {
        return 'taleo-jobs';
    }

    protected function shouldEnqueue(): bool
    {
        return true;
    }

    /**
     * Register assets only when shortcode isset in post content
     * @return void
     * @throws Exception
     */
    protected function enqueueAssets(): void
    {
        global $post;

        if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'taleo_jobs')) {

            $handle = GAMMA_JFT_PLUGIN_NAME . '-taleo-list-of-jobs-view-script';

            if ( ! wp_script_is( $handle ) ) {

                $jsData = AssetRegister::getAssetData('js/blocks/taleo-list-of-jobs/build/frontend.asset.php');

                wp_register_script(
                    $handle,
                    GAMMA_JFT_URL . 'js/blocks/taleo-list-of-jobs/build/frontend.js',
                    $jsData['dependencies'],
                    $jsData['version'],
                    true
                );

                wp_enqueue_script($handle);

                wp_enqueue_style(
                    GAMMA_JFT_PLUGIN_NAME . '-taleo-list-of-jobs-view-style',
                    GAMMA_JFT_URL . 'js/blocks/taleo-list-of-jobs/build/frontend.css',
                    [],
                    $jsData['version']
                );


            }

        }
    }


}
