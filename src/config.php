<?php
/**
 * Appraisal Management System (AMS) - Configuration File
 *
 * This file contains all configuration settings for the AMS application.
 * DO NOT commit this file to version control with actual credentials!
 */

// Prevent direct access
if (!defined('AMS_ACCESS')) {
    define('AMS_ACCESS', true);
}

// ============================================
// APPLICATION INFORMATION
// ============================================

define('APP_NAME', 'Appraisal Management System');
define('APP_SHORT_NAME', 'AMS');
define('APP_VERSION', '1.0.0');
define('APP_DESCRIPTION', 'Employee Performance Appraisal and Management System');

// ============================================
// ENVIRONMENT CONFIGURATION
// ============================================

define('ENVIRONMENT', 'development'); // 'development' or 'production'
define('DEBUG_MODE', true); // Set to false in production

// ============================================
// URL CONFIGURATION
// ============================================

// Base URL of the application (without trailing slash)
define('SITE_URL', 'https://ams.kaizenapps.co.in');
define('BASE_PATH', '/src');

// ============================================
// DATABASE CONFIGURATION
// ============================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'kaizenap_ams_db');
define('DB_USER', 'kaizenap_ams_user');
define('DB_PASS', 'Cric$2009');
define('DB_CHARSET', 'utf8mb4');

// ============================================
// KAIZEN AUTH SSO CONFIGURATION
// ============================================

define('KAIZEN_AUTH_URL', 'https://auth.kaizenapps.co.in');
define('KAIZEN_APP_ID', 'kaizen_ams_dd6af5a5');
define('KAIZEN_APP_SECRET', 'dec22d56356090002d599327e65c0a9d8a110178a9ba3cc06d03b12232532ee1');
define('KAIZEN_AUTH_API_URL', KAIZEN_AUTH_URL . '/api');

// ============================================
// SESSION CONFIGURATION
// ============================================

define('SESSION_NAME', 'PMS_SESSION');
define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds
define('REMEMBER_ME_DURATION', 604800); // 7 days in seconds

// ============================================
// SECURITY SETTINGS
// ============================================

// CSRF Protection
define('CSRF_TOKEN_NAME', 'pms_csrf_token');
define('CSRF_TOKEN_LENGTH', 32);

// Password Policy (for future non-SSO users)
define('PASSWORD_MIN_LENGTH', 8);
define('PASSWORD_REQUIRE_UPPERCASE', true);
define('PASSWORD_REQUIRE_LOWERCASE', true);
define('PASSWORD_REQUIRE_NUMBER', true);
define('PASSWORD_REQUIRE_SPECIAL', true);
define('PASSWORD_EXPIRY_DAYS', 90);

// File Upload Security
define('UPLOAD_MAX_SIZE', 10 * 1024 * 1024); // 10 MB in bytes
define('UPLOAD_MAX_FILES_PER_APPRAISAL', 20);
define('UPLOAD_ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv', 'jpg', 'jpeg', 'png', 'ppt', 'pptx']);

// ============================================
// FILE PATHS
// ============================================

define('ROOT_PATH', dirname(__FILE__));
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('TEMP_PATH', ROOT_PATH . '/temp');
define('LOGS_PATH', ROOT_PATH . '/logs');

// ============================================
// APPRAISAL SYSTEM SETTINGS
// ============================================

// Rating Scale
define('RATING_MIN', 1);
define('RATING_MAX', 5);
define('RATING_LABELS', [
    1 => 'Poor',
    2 => 'Below Expectations',
    3 => 'Meets Expectations',
    4 => 'Exceeds Expectations',
    5 => 'Outstanding'
]);

// Goal Settings
define('GOAL_MIN_COUNT', 1);
define('GOAL_MAX_COUNT', 10);
define('GOAL_WEIGHTAGE_TOTAL', 100); // Must equal 100%

// Competency Settings
define('COMPETENCY_MIN_COUNT', 1);
define('COMPETENCY_MAX_COUNT', 7);

// Notification Settings
define('NOTIFICATION_RETENTION_DAYS', 30);

// ============================================
// PAGINATION & DISPLAY
// ============================================

define('RECORDS_PER_PAGE', 25);
define('DASHBOARD_RECENT_ITEMS', 10);

// ============================================
// DATE & TIME CONFIGURATION
// ============================================

define('TIMEZONE', 'Asia/Kolkata');
date_default_timezone_set(TIMEZONE);

define('DATE_FORMAT', 'Y-m-d');
define('DATETIME_FORMAT', 'Y-m-d H:i:s');
define('DISPLAY_DATE_FORMAT', 'd-m-Y');
define('DISPLAY_DATETIME_FORMAT', 'd-m-Y h:i A');

// ============================================
// ERROR HANDLING
// ============================================

if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT);
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', LOGS_PATH . '/php_errors.log');
}

// ============================================
// AUDIT & LOGGING
// ============================================

define('AUDIT_LOG_RETENTION_YEARS', 7);
define('ACTIVITY_LOG_ENABLED', true);

// ============================================
// EMAIL CONFIGURATION (Phase 2)
// ============================================

define('SMTP_ENABLED', false); // Enable in Phase 2
define('SMTP_HOST', '');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_FROM_EMAIL', 'noreply@kaizenapps.co.in');
define('SMTP_FROM_NAME', APP_NAME);

// ============================================
// IMPORT/EXPORT SETTINGS
// ============================================

define('IMPORT_MAX_FILE_SIZE', 5 * 1024 * 1024); // 5 MB
define('IMPORT_ALLOWED_FORMATS', ['xlsx', 'csv']);
define('EXPORT_FORMATS', ['xlsx', 'csv', 'pdf']);

// ============================================
// CACHE SETTINGS
// ============================================

define('CACHE_ENABLED', false); // Enable for production
define('CACHE_DURATION', 3600); // 1 hour in seconds

// ============================================
// API SETTINGS
// ============================================

define('API_RATE_LIMIT', 100); // Requests per minute
define('API_TIMEOUT', 30); // Seconds

// ============================================
// HELPER FUNCTIONS
// ============================================

/**
 * Get full URL path
 * @param string $path Relative path
 * @return string Full URL
 */
function url($path = '') {
    return SITE_URL . BASE_PATH . '/' . ltrim($path, '/');
}

/**
 * Get asset URL
 * @param string $asset Asset path relative to assets folder
 * @return string Full asset URL
 */
function asset($asset) {
    return SITE_URL . BASE_PATH . '/assets/' . ltrim($asset, '/');
}

/**
 * Redirect to a page
 * @param string $url URL to redirect to
 * @param int $statusCode HTTP status code
 */
function redirect($url, $statusCode = 302) {
    header('Location: ' . $url, true, $statusCode);
    exit;
}

/**
 * Sanitize output
 * @param string $string Input string
 * @return string Sanitized string
 */
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Format date for display
 * @param string $date Date string
 * @param string $format Format (default: DISPLAY_DATE_FORMAT)
 * @return string Formatted date
 */
function formatDate($date, $format = DISPLAY_DATE_FORMAT) {
    if (empty($date)) return '';
    $timestamp = strtotime($date);
    return date($format, $timestamp);
}

/**
 * Format datetime for display
 * @param string $datetime Datetime string
 * @param string $format Format (default: DISPLAY_DATETIME_FORMAT)
 * @return string Formatted datetime
 */
function formatDateTime($datetime, $format = DISPLAY_DATETIME_FORMAT) {
    if (empty($datetime)) return '';
    $timestamp = strtotime($datetime);
    return date($format, $timestamp);
}

/**
 * Check if user has permission
 * @param string $permission Permission key
 * @return bool
 */
function hasPermission($permission) {
    require_once INCLUDES_PATH . '/AccessControl.php';
    $ac = AccessControl::getInstance();
    return $ac->hasPermission($permission);
}

// ============================================
// AUTO-LOAD COMMON INCLUDES
// ============================================

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// Load database connection
require_once INCLUDES_PATH . '/database.php';

// ============================================
// END OF CONFIGURATION
// ============================================
?>
