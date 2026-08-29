<?php
/**
 * Logout
 * Destroys session and redirects to login page.
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/functions.php';

initSession();

// Clear all session data
$_SESSION = [];

// Destroy the session cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Destroy the session
session_destroy();

// Start a new session for flash message
session_start();
setFlash('success', 'You have been logged out successfully.');

header('Location: ' . BASE_URL . '/auth/login.php');
exit;
