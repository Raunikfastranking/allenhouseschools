<?php

/**
 * Environment helpers: local vs public production behavior (TLS verification, robots, etc.).
 */

if (!function_exists('is_app_local')) {
    function is_app_local()
    {
        $env = getenv('APP_ENV');
        if (is_string($env) && $env !== '') {
            $e = strtolower(trim($env));
            if ($e === 'production' || $e === 'prod') {
                return false;
            }
            if ($e === 'local' || $e === 'development' || $e === 'dev') {
                return true;
            }
        }

        $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
        if ($host === '') {
            return false;
        }
        if ($host === 'localhost') {
            return true;
        }
        if (strpos($host, '127.0.0.1') === 0) {
            return true;
        }
        if ($host === '[::1]' || strpos($host, '[::1]:') === 0) {
            return true;
        }
        if (strpos($host, 'localhost:') === 0) {
            return true;
        }
        if (strpos($host, '.local') !== false || strpos($host, '.test') !== false) {
            return true;
        }

        return false;
    }
}

if (!function_exists('is_production_public_host')) {
    function is_production_public_host()
    {
        $host = strtolower($_SERVER['HTTP_HOST'] ?? '');

        return $host === 'allenhouseschools.com'
            || $host === 'www.allenhouseschools.com';
    }
}

if (!function_exists('meta_robots_content')) {
    function meta_robots_content($whenProduction = 'index, follow')
    {
        return is_production_public_host() ? $whenProduction : 'noindex, nofollow';
    }
}

if (!function_exists('curl_ssl_verify_enabled')) {
    function curl_ssl_verify_enabled()
    {
        return false;
    }
}

if (!function_exists('apply_curl_ssl_options')) {
    function apply_curl_ssl_options($ch)
    {
        $verify = curl_ssl_verify_enabled();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $verify);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $verify ? 2 : 0);
    }
}

require_once __DIR__ . '/api-bootstrap.php';
