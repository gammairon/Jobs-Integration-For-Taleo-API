<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 30.09.2025
 */

namespace gamma_jft\shortcodes;

use gamma_jft\View;

abstract class BaseShortcode
{

    const BASE_VIEW_PATH = 'shortcodes/';


    public function __construct()
    {
        add_action('wp_enqueue_scripts', function () {
            if ($this->shouldEnqueue()) {
                $this->enqueueAssets();
            }
        });
    }

    /**
     * @param array $atributes
     * @return string
     */
    public function init(array $atributes): string
    {
        $atributes = shortcode_atts(
            $this->getDefaultAtributes(),
            $atributes,
            $this->getShortcodeTag()
        );

        return View::getRender(self::BASE_VIEW_PATH . $this->getViewPath(), $atributes);
    }

    /**
     * @return bool
     */
    protected function shouldEnqueue(): bool
    {
        return false;
    }

    /**
     * @return void
     */
    protected function enqueueAssets(): void
    {
        // wp_enqueue_script
    }

    /**
     * @return array
     */
    abstract protected function getDefaultAtributes(): array;

    /**
     * Template patch
     * @return string
     */
    abstract protected function getViewPath(): string;

    /**
     * Shortcode Name
     * @return string
     */
    abstract public function getShortcodeTag(): string;

}
