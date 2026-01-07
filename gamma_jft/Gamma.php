<?php

/**
 * @author Artem <gammaironak@gmail.com>
 * @date 29.08.2025
 */

namespace gamma_jft;

use gamma_jft\admin\AdminPageRegister;
use gamma_jft\front\CustomPageRegister;
use gamma_jft\gutenberg\BlockRegister;
use gamma_jft\restApi\ApiEndpointsRegister;
use gamma_jft\shortcodes\ShortcodeRegister;

final class Gamma
{

    public function run(): void
    {
        //Register assets
        new AssetRegister();
        //Admin Page Register
        new AdminPageRegister();
        //Custom Page Register
        new CustomPageRegister();
        //Shortcode Register
        new ShortcodeRegister();
        //Register API Endpoints
        new ApiEndpointsRegister();
        //Register Blocks
        new BlockRegister();

    }
}
