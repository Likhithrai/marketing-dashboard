<?php
/**
 * Process Login
 * Validates credentials, creates session, redirects.
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

initSession();

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}

// Validate CSRF token
$csrfToken = $_POST['csrf_token'] ?? '';
if (!validateCSRFToken($csrfToken)) {
    setFlash('danger', 'Invalid request. Please try again.');
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}

// Get and sanitize inputs
$username = sanitize($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validate required fields
if (empty($username) || empty($password)) {
    setFlash('danger', 'Please enter both username and password.');
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}

try {
    $db = getDB();
    
    // Look up user by username (prepared statement)
    $stmt = $db->prepare('SELECT id, username, email, password_hash, full_name, role, is_active FROM users WHERE username = :username LIMIT 1');
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();
    
    // Verify user exists and password matches
    if (!$user || !password_verify($password, $user['password_hash'])) {
        setFlash('danger', 'Invalid username or password.');
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
    
    // Check if account is active
    if (!$user['is_active']) {
        setFlash('danger', 'Your account has been deactivated. Please contact an administrator.');
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
    
    // Regenerate session ID to prevent session fixation
    session_regenerate_id(true);
    
    // Store user data in session
    $_SESSION['user_id']       = $user['id'];
    $_SESSION['username']      = $user['username'];
    $_SESSION['email']         = $user['email'];
    $_SESSION['full_name']     = $user['full_name'];
    $_SESSION['role']          = $user['role'];
    $_SESSION['last_activity'] = time();
    
    // Clear CSRF token to generate a new one
    unset($_SESSION['csrf_token']);
    
    // Redirect to dashboard
    setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
    
} catch (PDOException $e) {
    error_log('Login error: ' . $e->getMessage());
    setFlash('danger', 'A system error occurred. Please try again later.');
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}
