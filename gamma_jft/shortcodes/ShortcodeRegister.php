<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 30.09.2025
 */

namespace gamma_jft\shortcodes;

use Exception;
use InvalidArgumentException;

/**
 * Main class shortcode, register shortcode
 */
class ShortcodeRegister
{

    protected array $shortcodes = [
        TaleoJobsShortcode::class
    ];

    /**
     * @throws Exception
     */
    function __construct()
    {

        foreach ($this->shortcodes as $shortcodeClass){

            if(class_exists($shortcodeClass)){

                $shortcodeObj = new $shortcodeClass();

                if( $shortcodeObj instanceof BaseShortcode)
                    add_shortcode( $shortcodeObj->getShortcodeTag(), [$shortcodeObj, 'init']);
                else
                    throw new InvalidArgumentException('Error: ' . esc_html($shortcodeClass) . ' should be extends ' . esc_html(BaseShortcode::class));

            }
            else{
                throw new Exception('Error: ' . esc_html($shortcodeClass) . ' do not exist');
            }
        }
    }


}
