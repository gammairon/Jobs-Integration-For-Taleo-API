<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 25.09.2025
 */

namespace gamma_jft\restApi\routes;

use gamma_jft\externalApi\Service;
use gamma_jft\externalApi\ServiceFactory;
use gamma_jft\restApi\actions\Action;
use WP_REST_Request;
use Exception;
use WP_Error;

class FrontRoute extends BaseRoute
{

    const BASE_URL = '/get-jobs-data';

    private Service $service;

    public function __construct()
    {
        $this->service = ServiceFactory::createTaleoService();
    }

    /**
     * @return array|Action[]
     */
    public function defineActions(): array
    {
        return [
            Action::get(self::BASE_URL, [$this, 'get']),
        ];
    }

    /**
     * Get Data from API
     *
     * @param WP_REST_Request $request
     * @return array|WP_Error
     */
    public function get( WP_REST_Request  $request ): array|WP_Error
    {
        try {
            return [
                'jobsData' => $this->service->getJobsData()
            ];
        } catch (Exception $e) {
            //throw new Exception('Fetch Jobs Data Failed!');
            return new WP_Error(
                'gamma_jft',
                'Fetch Jobs Data Failed!',
                [ 'status' => 500 ]
            );
        }
    }

    public function permissionCallback(WP_REST_Request $request): bool
    {
        return true;
    }
}
