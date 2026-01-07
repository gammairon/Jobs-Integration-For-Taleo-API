<?php

/**
 * @author Artem <gammaironak@gmail.com>
 * @date 16.09.2025
 */

namespace gamma_jft\externalApi\httpClients;

use gamma_jft\externalApi\interfaces\HttpClientInterface;
use WP_Error;
use Exception;

class WPHttpClient implements HttpClientInterface
{
    public function get(string $url, array $options = []): array
    {
        $response = wp_remote_get($url, $options);

        if ($response instanceof WP_Error) {
            throw new Exception('HTTP GET request failed: ' . esc_html($response->get_error_message()));
        }

        return json_decode($response['body'], true);
    }

    public function post(string $url, array $options = []): array
    {

        $response = wp_remote_post($url, $options);

        if ($response instanceof WP_Error) {
            throw new Exception('HTTP POST request failed: ' . esc_html($response->get_error_message()));
        }

        return json_decode($response['body'], true);
    }
}
