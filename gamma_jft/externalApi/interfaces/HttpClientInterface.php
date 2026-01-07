<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 16.09.2025
 */

namespace gamma_jft\externalApi\interfaces;

interface HttpClientInterface
{
    public function get(string $url, array $options = []): array;

    public function post(string $url, array $options = []): array;
}
