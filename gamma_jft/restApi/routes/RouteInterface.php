<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 30.08.2025
 */

namespace gamma_jft\restApi\routes;

use WP_REST_Request;

interface RouteInterface
{
    public function getActions(): array;

    public function permissionCallback(WP_REST_Request $request): bool;

}
