<?php
require_once __DIR__ . '/environment.php';

if (!defined('ALLEN_GROUP_BRANCH_ID')) {
    define('ALLEN_GROUP_BRANCH_ID', 11);
}

$api_url = rtrim(API_BASE_URL, '/');
require_once __DIR__ . '/layout-helpers.php';

function fetchMultipleApiData($endpoints)
{
    $baseUrl = rtrim(API_BASE_URL, '/') . '/api';
    $mh = curl_multi_init();
    $curlHandles = [];
    $responses = [];
    // Create all curl handles
    foreach ($endpoints as $key => $endpoint) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $baseUrl . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, api_auth_headers());
        apply_curl_ssl_options($ch);
        curl_multi_add_handle($mh, $ch);
        $curlHandles[$key] = $ch;
    }
    $running = null;
    do {
        $status = curl_multi_exec($mh, $running);

        if ($status > CURLM_OK) {
            break;
        }
        curl_multi_select($mh);
        usleep(10000);
    } while ($running > 0);

    // Collect responses
    foreach ($curlHandles as $key => $ch) {
        $content = curl_multi_getcontent($ch);
        $responses[$key] = json_decode($content, true);
        curl_multi_remove_handle($mh, $ch);
        curl_close($ch);
    }
    curl_multi_close($mh);
    return $responses;
}
$endpoints = [
    'home_data'  => '/pages/home-page-allen-group',
    'statistic_data' => '/statistics/branch/11',
    'about_data'  => '/pages/about-us-page-allen-group',
    'academics_data'  => '/pages/academics-page-allen-group',
    'teaching_data'  => '/pages/teaching-methods-page-allen-group',
    'cambridgecurriculum_data'  => '/pages/cambridge-curriculum-page-allen-group',
    'animationmaster_data'  => '/pages/animation-master-class-page-allen-group',
    'debateclub_data'  => '/pages/debate-club-page-allen-group',
    'peereducators_data'  => '/pages/peer-educators-club-page-allen-group',
    'coding_data'  => '/pages/coding-page-allen-group',
    'entrepreneur_data'  => '/pages/entrepreneur-dream-hub-page-allen-group',
    'mun_data'  => '/pages/mun-page-allen-group',
    'oluxismart_data'  => '/pages/oluxi-smart-skills-page-allen-group',
    'robotics_data'  => '/pages/robotics-page-allen-group',
    'sports_data'  => '/pages/sports-page-allen-group',
    'faqs_data'  => '/pages/faqs-page-allen-group',
    'privacy_data'  => '/pages/privacy-and-policy-page-allen-group',
    'terms_data'  => '/pages/terms-and-conditions-page-allen-group',
    'contactus_data'  => '/pages/contact-us-page-allen-group',
    'footer_data'  => '/public/branches/11/layout-parts',
    'scroll_text_data' => '/scrolling-texts/branch/11',
    'photo_data' => '/galleries/type/gallery/branch/11',
    'jobs_data' => '/jobs/branch/11',
    'excellenceaction_data'  => '/pages/excellence-in-action-page-allen-group',
    'celebratingexcellence_data'  => '/pages/celebrating-excellence-page-allen-group',
    'excellencespotlight_data'  => '/pages/excellence-in-the-spotlight-page-allen-group',
    'embark_data'  => '/pages/embark-on-a-journey-of-excellence-page-allen-group',
    'video_data'  => '/videos/branch/11',
    
];

$data = fetchMultipleApiData($endpoints);
$home_data   = $data['home_data'];
$statistic_data   = $data['statistic_data'];
$about_data   = $data['about_data'];
$academics_data   = $data['academics_data'];
$teaching_data   = $data['teaching_data'];
$cambridgecurriculum_data   = $data['cambridgecurriculum_data'];
$animationmaster_data   = $data['animationmaster_data'];
$debateclub_data   = $data['debateclub_data'];
$peereducators_data   = $data['peereducators_data'];
$coding_data   = $data['coding_data'];
$entrepreneur_data   = $data['entrepreneur_data'];
$mun_data   = $data['mun_data'];
$oluxismart_data   = $data['oluxismart_data'];
$robotics_data   = $data['robotics_data'];
$sports_data   = $data['sports_data'];
$faqs_data   = $data['faqs_data'];
$privacy_data   = $data['privacy_data'];
$terms_data   = $data['terms_data'];
$contactus_data   = $data['contactus_data'];
$footer_data   = $data['footer_data'];
$scroll_text_data   = $data['scroll_text_data'];
$photo_data   = $data['photo_data'];
$jobs_data   = $data['jobs_data'];
$excellenceaction_data   = $data['excellenceaction_data'];
$celebratingexcellence_data   = $data['celebratingexcellence_data'];
$excellencespotlight_data   = $data['excellencespotlight_data'];
$embark_data   = $data['embark_data'];
$video_data   = $data['video_data'];


  

