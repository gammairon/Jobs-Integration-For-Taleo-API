<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 29.08.2025
 */

namespace gamma_jft\restApi;


//Register API Routes
use Exception;
use gamma_jft\restApi\actions\Action;
use gamma_jft\restApi\routes\AdminRoute;
use gamma_jft\restApi\routes\FrontRoute;
use gamma_jft\restApi\routes\RouteInterface;

class ApiEndpointsRegister
{

    const BASE_URL = 'gamma-taleo/v1';

    /**
     * @var array|string[]
     */
    private array $routes = [
        AdminRoute::class,
        FrontRoute::class,
    ];

    public function __construct()
    {

        add_action( 'rest_api_init', [ $this, 'registerRoutes' ] );
    }

    /**
     * @return void
     * @throws Exception
     */
    public function registerRoutes(): void
    {
        foreach ($this->routes as $routeClass) {

            foreach ($this->getRoute($routeClass)->getActions() as $action) {
                $this->registerRouteActions($action);
            }

        }
    }

    protected function registerRouteActions(Action $action): void
    {

        register_rest_route(
            self::BASE_URL,
            $action->getUrl(),
            $action->toArray()
        );
    }

    protected function getRoute(string $routeClass): RouteInterface
    {
        if (!class_exists($routeClass))
            throw new Exception('Class ' . esc_html($routeClass) . ' not found');


        return new $routeClass();
    }
}
