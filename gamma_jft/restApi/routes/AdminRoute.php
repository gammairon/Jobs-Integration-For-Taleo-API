<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 30.08.2025
 */

namespace gamma_jft\restApi\routes;

use gamma_jft\restApi\actions\Action;
use gamma_jft\restApi\services\AdminService;
use WP_REST_Request;
use Exception;
use WP_Error;

class AdminRoute extends BaseRoute
{

    const BASE_URL = '/settings';

    private AdminService $service;

    public function __construct()
    {
        $this->service = new AdminService();
    }

    /**
     * @return array|Action[]
     */
    public function defineActions(): array
    {
        return [
            Action::get(self::BASE_URL, [$this, 'get']),
            Action::post(self::BASE_URL, [$this, 'post']),
            Action::get(self::BASE_URL . '/check-connection', [$this, 'checkConnection']),
        ];
    }

    /**
     * Get Settings
     *
     * @param WP_REST_Request $request
     * @return array|WP_Error
     */
    public function get( WP_REST_Request  $request ): array|WP_Error
    {
        try {
            return $this->service->getSettings();
        } catch (Exception $e) {

            return new WP_Error(
                'gamma_jft',
                $e->getMessage(),
                [ 'status' => 500 ]
            );
        }
    }

    /**
     * Update Settings
     *
     * @param WP_REST_Request $request
     * @return array|WP_Error
     */
    public function post( WP_REST_Request  $request ): array|WP_Error
    {
        try {
            return $this->service->updateSettings($request);
        } catch (Exception $e) {
            return new WP_Error(
                'gamma_jft',
                $e->getMessage(),
                [ 'status' => 500 ]
            );
        }
    }

    /**
     * Check connection with API
     *
     * @param WP_REST_Request $request
     * @return array
     */
    public function checkConnection(WP_REST_Request $request): array
    {
        return [
            'success' => $this->service->checkApiConnection()
        ];
    }

    public function permissionCallback(WP_REST_Request $request): bool
    {
        return current_user_can('manage_options');
    }

}
