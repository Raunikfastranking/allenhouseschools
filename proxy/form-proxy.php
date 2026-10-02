<?php

require_once dirname(__DIR__) . '/includes/environment.php';

if (!defined('SCHOOL_ID')) {
    define('SCHOOL_ID', 1);
}

header('Content-Type: application/json');

$path = $_GET['path'] ?? '';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';

// Try payload sent in the query string first (some extensions/browsers strip POST bodies).
if (!empty($_GET['payload'])) {
    $data = json_decode($_GET['payload'], true) ?: [];
} else {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true) ?: [];
    if (empty($data) && !empty($_POST)) {
        $data = $_POST;
    }
}

$schoolId = (int) SCHOOL_ID;
$parts = explode('/', $path);

$branchId = (int) (defined('ALLEN_GROUP_BRANCH_ID') ? ALLEN_GROUP_BRANCH_ID : 11);
$languageId = 1;
$cmsApi = (defined('API_BASE_URL') ? rtrim(API_BASE_URL, '/') : 'https://dps.allenhouseschools.com') . '/api';

function cmsProxyError(string $message): void
{
    http_response_code(200);
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

function buildEnquiryPayload(array $data, int $schoolId, int $branchId, int $languageId): array
{
    $studentName = trim((string) ($data['studentName'] ?? ''));
    $parentName = trim((string) ($data['parentName'] ?? ''));
    $email = trim((string) ($data['email'] ?? ''));
    $phone = trim((string) ($data['mobile'] ?? $data['phone'] ?? ''));
    $grade = trim((string) ($data['grade'] ?? ''));
    $city = trim((string) ($data['city'] ?? ''));
    $pincode = trim((string) ($data['pincode'] ?? ''));
    $source = trim((string) ($data['source'] ?? 'website'));
    $sourceType = trim((string) ($data['source_type'] ?? $data['sourceType'] ?? 'organic'));
    $name = $parentName !== '' ? $parentName : $studentName;

    $message = trim((string) ($data['message'] ?? ''));
    if ($message === '') {
        $message = 'I want admission details for ' . ($grade !== '' ? $grade : 'the selected grade') . '.';
    }

    return [
        'school_id' => $schoolId,
        'branch_id' => $branchId,
        'language_id' => $languageId,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'student_name' => $studentName,
        'parent_name' => $parentName,
        'grade' => $grade,
        'city' => $city,
        'pincode' => $pincode,
        'enquiry_type' => 'admission',
        'subject' => 'Admission Enquiry',
        'message' => $message,
        'priority' => 'medium',
        'status' => 'new',
        'source' => $source,
        'source_type' => $sourceType,
        'session' => '',
    ];
}

function buildContactPayload(array $data, int $schoolId, int $branchId, int $languageId): array
{
    $name = trim((string) ($data['name'] ?? ''));
    $email = trim((string) ($data['email'] ?? ''));
    $phone = trim((string) ($data['mobile'] ?? $data['phone'] ?? ''));
    $rawQuery = trim((string) ($data['query'] ?? ''));
    $message = trim((string) ($data['message'] ?? ''));

    $queryMap = [
        'General' => 'General',
        'Admission Related' => 'Admission',
        'Job Related' => 'Job',
        'Suggestion/Feedback' => 'Feedback',
    ];
    $queryType = $queryMap[$rawQuery] ?? ($rawQuery !== '' ? $rawQuery : 'General');

    $subjectMap = [
        'Admission' => 'Admission Inquiry',
        'Job' => 'Job Inquiry',
        'Feedback' => 'Suggestion/Feedback',
        'General' => 'General Inquiry',
    ];
    $subject = $subjectMap[$queryType] ?? 'General Inquiry';

    return [
        'school_id' => $schoolId,
        'branch_id' => $branchId,
        'language_id' => $languageId,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => $subject,
        'message' => $message,
        'query_type' => $queryType,
    ];
}

function buildNewsletterPayload(array $data, int $schoolId, int $branchId, int $languageId): array
{
    $email = trim((string) ($data['email'] ?? ''));
    $local = strstr($email, '@', true);
    $name = 'Newsletter Subscriber';
    if ($local !== false && ($local = trim(str_replace(['.', '_', '-'], ' ', $local))) !== '') {
        $name = ucwords($local);
    }

    return [
        'name' => $name,
        'email' => $email,
        'school_id' => $schoolId,
        'branch_id' => $branchId,
        'language_id' => $languageId,
        'status' => 'active',
        'subscription_source' => trim((string) ($data['subscription_source'] ?? $data['source'] ?? 'website')),
    ];
}

$routes = [
    'save-enqury-form' => ['endpoint' => 'enquiries', 'builder' => 'buildEnquiryPayload'],
    'save-contact-us-form' => ['endpoint' => 'contact-queries', 'builder' => 'buildContactPayload'],
    'subsscribe-news-letter' => ['endpoint' => 'subscribers', 'builder' => 'buildNewsletterPayload'],
];

if (count($parts) < 2 || !isset($routes[$parts[0]])) {
    cmsProxyError('Invalid proxy path.');
}

$route = $routes[$parts[0]];
$payload = call_user_func($route['builder'], $data, $schoolId, $branchId, $languageId);
$url = $cmsApi . '/' . $route['endpoint'];

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => api_auth_headers(['Content-Type: application/json', 'Accept: application/json']),
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => 0,
    CURLOPT_TIMEOUT => 20,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($response === false) {
    cmsProxyError('Unable to reach the submission server. ' . $curlError);
}

$decoded = json_decode($response, true);

if ($httpCode < 200 || $httpCode >= 300) {
    $message = 'Submission failed. ';
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        if (!empty($decoded['message'])) {
            $message .= $decoded['message'];
        } elseif (!empty($decoded['error'])) {
            $message .= is_string($decoded['error']) ? $decoded['error'] : json_encode($decoded['error']);
        } elseif (!empty($decoded['errors'])) {
            $message .= json_encode($decoded['errors']);
        } else {
            $message .= 'Upstream returned HTTP ' . $httpCode . '.';
        }
    } else {
        $message .= 'Upstream returned HTTP ' . $httpCode . '.';
    }

    $message .= ' | Method: ' . $requestMethod;
    $message .= ' | Received keys: ' . (is_array($data) ? implode(', ', array_keys($data)) : 'none');
    $message .= ' | Sent keys: ' . (is_array($payload) ? implode(', ', array_keys($payload)) : 'none');

    http_response_code(200);
    echo json_encode([
        'success' => false,
        'message' => $message,
        'upstream_status' => $httpCode,
        'details' => $decoded !== null ? $decoded : $response,
    ]);
    exit;
}

if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && !array_key_exists('success', $decoded)) {
    $decoded['success'] = true;
    $response = json_encode($decoded);
}

http_response_code($httpCode);
echo $response;
