<?php
/**
 * ArtSpotlight — Artist Information Portal
 * File: includes/functions.php
 * Description: Helper utility functions for security, formatting, and session checks.
 */

// Start session if not started already
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Sanitize string for secure HTML rendering (XSS protection)
 */
function sanitize($data) {
    if ($data === null) return '';
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

/**
 * Return allowed artist categories
 */
function get_categories() {
    return [
        'Singers',
        'Dancers',
        'Photographers',
        'Musicians',
        'Painters',
        'Actors',
        'DJs',
        'Other Artists'
    ];
}

/**
 * Return resolved image URL or default placeholder
 */
function get_artist_image_url($image_path, $base_path = '') {
    if (empty($image_path)) {
        return $base_path . 'assets/images/placeholder.svg';
    }
    // If it's an external URL (e.g. Unsplash or CDN)
    if (filter_var($image_path, FILTER_VALIDATE_URL)) {
        return $image_path;
    }
    // If it's a local upload
    return $base_path . 'uploads/' . lhtmlspecialchars_filename($image_path);
}

function lhtmlspecialchars_filename($filename) {
    return htmlspecialchars(basename($filename), ENT_QUOTES, 'UTF-8');
}

/**
 * Check if administrator session is active
 */
function is_admin_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Require administrator authentication or redirect to login
 */
function require_admin_auth() {
    if (!is_admin_logged_in()) {
        header('Location: login.php?error=unauthorized');
        exit;
    }
}

/**
 * Set flash alert message
 */
function set_flash_message($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type, // 'success' or 'error'
        'message' => $message
    ];
}

/**
 * Retrieve and clear flash alert message
 */
function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $msg = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $msg;
    }
    return null;
}
?>
