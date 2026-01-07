<?php

/**
 * @author Artem <gammaironak@gmail.com>
 * @date 16.09.2025
 */

namespace gamma_jft\externalApi;

use gamma_jft\externalApi\adapters\TaleoAdapter;
use gamma_jft\externalApi\converters\TaleoJobConverter;
use gamma_jft\externalApi\httpClients\TaleoHttpClient;
use gamma_jft\externalApi\httpClients\WPHttpClient;

class ServiceFactory
{
    public static function createTaleoService(): Service
    {

        $settings = get_option(GAMMA_JFT_SETTINGS_NAME, [
            'hostUrl'  => '',
            'orgCode'  => '',
            'userName' => '',
            'password' => '',
            'cws'      => 0
        ]);


        $config = [
            'hostUrl'  => $settings['hostUrl'],
            'orgCode'  => $settings['orgCode'],
            'userName' => $settings['userName'],
            'password' => $settings['password'],
            'cws'      => (int) $settings['cws']
        ];
        //Create Taleo adapter
        $httpClient = new WPHttpClient();
        $taleoClient = new TaleoHttpClient($config, $httpClient);
        $taleoConverter = new TaleoJobConverter($config);
        $adapter = new TaleoAdapter($taleoClient, $taleoConverter);
        return new Service($adapter);
    }
}
