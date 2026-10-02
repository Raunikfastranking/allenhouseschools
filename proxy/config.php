<?php
// Central config for API base URL, branch ID, and JWT auth
define('API_BASE_URL', 'https://dps.allenhouseschools.com/');
define('ALLEN_GROUP_BRANCH_ID', 11);
define('SCHOOL_ID', 2);
define('API_JWT_TOKEN', 'hgutuyg758374tg5f3738y87gusdfjhgjh$@.hgjgjhikj');

if (!function_exists('api_auth_headers')) {
    function api_auth_headers($extra = array())
    {
        $headers = array('Authorization: Bearer ' . API_JWT_TOKEN);
        foreach ($extra as $header) {
            $headers[] = $header;
        }
        return $headers;
    }
}
