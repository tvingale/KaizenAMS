<?php
/**
 * User Search API Proxy
 * Proxies requests to KaizenAuth API using server-side JWT token
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/kaizen_sso.php';
require_once __DIR__ . '/../includes/KaizenAuthAPI.php';

header('Content-Type: application/json');

// Check authentication
$ssoConfig = [
    'auth_domain' => KAIZEN_AUTH_URL,
    'app_id' => KAIZEN_APP_ID,
    'app_secret' => KAIZEN_APP_SECRET
];

$sso = new KaizenSSO($ssoConfig);

if (!$sso->isAuthenticated()) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$user = $sso->getUserInfo();

// Allow users with either admin.users or admin.settings permission to search
require_once __DIR__ . '/../includes/AccessControl.php';

$db = getDB();
$accessControl = new AccessControl($db, $user);

// Check if user has permission to search users (either admin.users or admin.settings)
$canSearch = $accessControl->hasPermission('admin.users') ||
             $accessControl->hasPermission('admin.settings');

if (!$canSearch) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'error' => 'Insufficient permissions. Admin access required.'
    ]);
    exit;
}

// Get search parameters
$query = $_GET['query'] ?? '';
$limit = min(intval($_GET['limit'] ?? 10), 50); // Max 50 results

if (strlen($query) < 2) {
    echo json_encode([
        'success' => false,
        'error' => 'Query must be at least 2 characters'
    ]);
    exit;
}

try {
    // Use our updated KaizenAuth API client with new gateway
    $api = new KaizenAuthAPI();
    $result = $api->searchUsers($query, $limit);

    // Return the result as-is
    echo json_encode($result);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Search failed: ' . $e->getMessage()
    ]);
}
?>
