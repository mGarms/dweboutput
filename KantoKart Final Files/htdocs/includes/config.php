<?php
/**
 * KantoKart Configuration for InfinityFree Hosting
 * This file contains all site-wide configuration settings
 */

// ============================================
// SITE CONFIGURATION
// ============================================

// Site name
define('SITE_NAME', 'KantoKart');

// Site tagline
define('SITE_TAGLINE', 'Your Neighborhood Market — Fresh, Fast, and Local');

// Admin email
define('ADMIN_EMAIL', 'admin@yourdomain.com');

// ============================================
// PATH CONFIGURATION (Auto-detected)
// ============================================

// Detect if using HTTPS
$is_https = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || 
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

$protocol = $is_https ? 'https://' : 'http://';

// Get the base path (works in subdirectories too)
$script_path = dirname($_SERVER['SCRIPT_NAME']);
$base_path = ($script_path === '/' || $script_path === '\\') ? '' : $script_path;

// Full site URL
define('SITE_URL', $protocol . $_SERVER['HTTP_HOST'] . $base_path);

// Asset paths
define('ASSETS_URL', SITE_URL . '/assets');
define('CSS_URL', ASSETS_URL . '/css');
define('JS_URL', ASSETS_URL . '/js');
define('IMG_URL', ASSETS_URL . '/images');

// ============================================
// SECURITY SETTINGS
// ============================================

// Session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', $is_https ? 1 : 0);

// Error reporting (disable in production)
// Set to E_ALL during development, 0 in production
error_reporting(0);
ini_set('display_errors', 0);

// For development/debugging, uncomment:
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// ============================================
// FILE UPLOAD SETTINGS
// ============================================

// Maximum file upload size (in bytes)
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB

// Allowed file types for product images
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// Upload directory (relative to site root)
define('UPLOAD_DIR', 'uploads');

// ============================================
// PAGINATION SETTINGS
// ============================================

define('PRODUCTS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 10);

// ============================================
// HELPER FUNCTIONS
// ============================================

/**
 * Generate full URL for a path
 * @param string $path Path relative to site root
 * @return string Full URL
 */
function url($path = '') {
    return SITE_URL . '/' . ltrim($path, '/');
}

/**
 * Redirect to a URL
 * @param string $path Path relative to site root
 */
function redirect_to($path) {
    header('Location: ' . url($path));
    exit();
}

/**
 * Check if user is logged in
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Get current user's role
 * @return string|null
 */
function get_user_role() {
    return $_SESSION['role'] ?? null;
}

/**
 * Sanitize output
 * @param string $text
 * @return string
 */
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Format currency
 * @param float $amount
 * @return string
 */
function format_currency($amount) {
    return '₱' . number_format($amount, 2);
}

/**
 * Format date
 * @param string $date
 * @param string $format
 * @return string
 */
function format_date($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}
?>
