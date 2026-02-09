<?php
/**
 * KantoKart - Authentication Check
 * Ensures user is logged in before accessing protected pages
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 */
function check_login() {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header("Location: ../login.php?error=Please login to continue");
        exit();
    }
}

/**
 * Check if user has specific role
 */
function check_role($required_role) {
    check_login();
    if ($_SESSION['role'] !== $required_role) {
        header("Location: ../index.php?error=Unauthorized access");
        exit();
    }
}

/**
 * Check if user is admin
 */
function check_admin() {
    check_role('admin');
}

/**
 * Check if user is vendor
 */
function check_vendor() {
    check_role('vendor');
}

/**
 * Check if user is customer
 */
function check_customer() {
    check_role('customer');
}

/**
 * Get current user ID
 */
function get_user_id() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

/**
 * Get current user role
 */
function get_user_role() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

/**
 * Check if user is logged in (returns boolean)
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}
?>