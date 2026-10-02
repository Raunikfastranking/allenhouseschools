<?php
/**
 * JWT + cURL SSL helpers. Safe to require multiple times.
 */

if (!function_exists('apply_curl_ssl_options')) {
    function apply_curl_ssl_options($ch)
    {
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    }
}

$configFile = dirname(__DIR__) . '/proxy/config.php';
if (is_readable($configFile)) {
    require_once $configFile;
}

if (!function_exists('api_auth_headers')) {
    if (!defined('API_JWT_TOKEN')) {
        define('API_JWT_TOKEN', 'hgutuyg758374tg5f3738y87gusdfjhgjh$@.hgjgjhikj');
    }
    if (!defined('ALLEN_GROUP_BRANCH_ID')) {
        define('ALLEN_GROUP_BRANCH_ID', 11);
    }
    if (!defined('API_BASE_URL')) {
        define('API_BASE_URL', 'https://dps.allenhouseschools.com/');
    }

    function api_auth_headers($extra = array())
    {
        $headers = array('Authorization: Bearer ' . API_JWT_TOKEN);
        foreach ($extra as $header) {
            $headers[] = $header;
        }
        return $headers;
    }
}
