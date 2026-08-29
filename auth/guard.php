<?php
/**
 * Authentication Guard
 * Include this file at the top of any page that requires login.
 * 
 * Usage:
 *   require_once __DIR__ . '/../auth/guard.php';
 *   requireLogin();           // Any authenticated user
 *   requireRole('admin');     // Admin only
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

/**
 * Require the user to be logged in.
 * Redirects to login page if not authenticated.
 */
function requireLogin(): void {
    initSession();
    
    if (!isLoggedIn()) {
        setFlash('warning', 'Please log in to access this page.');
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
    
    // Check if session has expired
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        // Session expired
        session_unset();
        session_destroy();
        session_start();
        setFlash('warning', 'Your session has expired. Please log in again.');
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
    
    // Update last activity timestamp
    $_SESSION['last_activity'] = time();
}

/**
 * Require the user to have a specific role.
 * Redirects to dashboard with error if unauthorized.
 * @param string $role
 */
function requireRole(string $role): void {
    requireLogin();
    
    if (!hasRole($role)) {
        setFlash('danger', 'You do not have permission to access this page.');
        header('Location: ' . BASE_URL . '/dashboard.php');
        exit;
    }
}
