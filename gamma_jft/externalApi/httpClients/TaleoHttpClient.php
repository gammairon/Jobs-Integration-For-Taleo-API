<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 17.09.2025
 */

namespace gamma_jft\externalApi\httpClients;

use gamma_jft\externalApi\interfaces\HttpClientInterface;
use gamma_jft\helpers\StringHelper;
use Exception;
use WP_Http_Cookie;

class TaleoHttpClient
{
    private ?string $authToken = null;

    private array $config;

    private HttpClientInterface $httpClient;

    private array $requestMethodMap = [
        'GET',
        'POST'
    ];

    public function __construct(array $config, HttpClientInterface $httpClient)
    {

        $this->httpClient = $httpClient;

        $this->config = wp_parse_args($config, [
            'hostUrl'  => '',
            'orgCode'  => '',
            'userName' => '',
            'password' => '',
            'cws'      => 0,
        ]);
    }

    public function getConfigParam(string $paramName)
    {
        return $this->config[$paramName] ?? null;
    }

    private function login(): void
    {
        try {
            $url = $this->buildUrl('/login');

            $response = $this->httpClient->post($url, [
                'body' => [
                    'orgCode' => $this->config['orgCode'],
                    'userName' => $this->config['userName'],
                    'password' => $this->config['password']
                ],
                'timeout' => 30
            ]);


            $this->checkResponseStatus($url, $response);

            $this->authToken = $response['response']['authToken'];

        } catch (Exception $e) {
            throw new Exception('Taleo login error: ' . esc_html($e->getMessage()));
        }
    }

    private function logout(): void
    {
        if (!$this->isAuthenticated()) {
            return;
        }

        try {
            $url = $this->buildUrl('/logout');

            $response = $this->httpClient->post($url, $this->getAuthData() );

            $this->checkResponseStatus('/logout', $response);

            $this->authToken = null;

        } catch (Exception $e) {
            throw new Exception('Taleo logout error: ' . esc_html($e->getMessage()));
        }
    }

    private function isAuthenticated(): bool
    {
        return !StringHelper::isEmpty($this->authToken);
    }

    private function getAuthData(): array
    {
        $cookies = new WP_Http_Cookie([
            'name' => 'authToken',
            'value' => $this->authToken
        ]);

        return [
            'cookies' => [$cookies],
            'timeout' => 30
        ];
    }

    public function makeRequest(string $method, string $urlPath, array $params = [], array $options = []): array
    {
        $this->login();

        try {

            if (!in_array($method, $this->requestMethodMap, true))
                throw new Exception('Invalid request method: ' . $method);

            $methodName = StringHelper::lower($method);

            $response = $this->$methodName($urlPath, $params, $options);

            $this->checkResponseStatus($urlPath, $response);

            return $response['response'];

        }catch (Exception $e) {
            throw new Exception('Taleo makeRequest error: ' . esc_html($e->getMessage()));
        } finally {
            $this->logout();
        }

    }

    private function checkResponseStatus(string $url, array $response): void
    {
        if (!$response['status']['success']) {

            $errorMsgRaw = $response['status']['detail']['errormessage'];

            if (is_array($errorMsgRaw) || is_object($errorMsgRaw)) {
                $errorMsg = json_encode($errorMsgRaw, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            } else {
                $errorMsg = (string) $errorMsgRaw;
            }

            throw new Exception('Taleo request failed: URL: ' . esc_html($url) . '; Error: ' . esc_html($errorMsg), esc_html($response['status']['detail']['errorcode']));
        }
    }

    private function buildUrl(string $urlPath, array $params = []): string
    {
        $url = preg_match('#^https?://#i', $urlPath) ? $urlPath : $this->config['hostUrl'] . $urlPath;

        return StringHelper::isEmpty($params) ? $url : $url . '?' . http_build_query($params);
    }

    private function buildPostOptions(array $options, array $bodyParams): array
    {
        $options['headers'] = array_merge([
            'Content-Type' => 'application/json'
        ], $options['headers'] ?? []);

        $options['body'] = $options['headers']['Content-Type'] === 'application/json' ? json_encode($bodyParams) : $bodyParams;

        return array_replace_recursive($this->getAuthData(), $options);
    }

    private function get(string $url, array $params = [], array $options = []): array
    {
        $url = $this->buildUrl($url, $params);

        $options = array_replace_recursive($this->getAuthData(), $options);

        return $this->httpClient->get($url, $options);
    }

    private function post(string $url, array $bodyParams = [], array $options = []): array
    {
        $url = $this->buildUrl($url);

        $options = $this->buildPostOptions($options, $bodyParams);

        return $this->httpClient->post($url, $options);
    }
}
