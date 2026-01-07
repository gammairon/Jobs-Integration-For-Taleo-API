<?php
/**
 * @author Artem <gammaironak@gmail.com>
 * @date 24.09.2025
 */

namespace gamma_jft\restApi\services;

use gamma_jft\externalApi\ServiceFactory;
use WP_REST_Request;
use Exception;

class AdminService
{

    const PASS_MASK = '********';


    public function getSettings(): array
    {
        $settings = get_option(GAMMA_JFT_SETTINGS_NAME, []);

        return [
            'data'    => $this->maskPassword($settings)
        ];
    }

    public function updateSettings(WP_REST_Request $request): array
    {
        $settings = $this->prepareSettings($request);

        update_option(GAMMA_JFT_SETTINGS_NAME, $settings);

        return [
            'message' => 'Settings saved successfully',
            'data'    => $this->maskPassword($settings)
        ];
    }

    public function checkApiConnection(): bool
    {

        try {

            ServiceFactory::createTaleoService()->getJobsData(['limit'  => 2]);

            return true;

        } catch (Exception $e) {
            return false;
        }
    }

    private function prepareSettings(WP_REST_Request $request): array
    {
        $params = $request->get_json_params();

        $savedSettings = get_option(GAMMA_JFT_SETTINGS_NAME, []);

        $settings = [
            'hostUrl'  => sanitize_text_field($params['hostUrl'] ?? ''),
            'userName' => sanitize_text_field($params['userName'] ?? ''),
            'orgCode'  => sanitize_text_field($params['orgCode'] ?? ''),
            'cws'      => (int) ($params['cws'] ?? 0)
        ];

        if ( trim($params['password']) === self::PASS_MASK ) {
            $settings['password'] = $savedSettings['password'];
        }
        else{
            $settings['password'] = sanitize_text_field($params['password'] ?? '');
        }

        return $settings;
    }

    private function maskPassword(array $settings): array
    {
        $settings['password'] = self::PASS_MASK;

        return $settings;
    }


}
