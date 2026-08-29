<?php
/**
 * Shared Utility Functions
 * Common helpers used across the application.
 */

// Start session if not already started
function initSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.cookie_httponly', '1');
        ini_set('session.cookie_samesite', 'Lax');
        session_start();
    }
}

// ============================================================
// CSRF Protection
// ============================================================

/**
 * Generate a CSRF token and store it in the session.
 * @return string
 */
function generateCSRFToken(): string {
    initSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Get the CSRF hidden input field HTML.
 * @return string
 */
function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(generateCSRFToken()) . '">';
}

/**
 * Validate CSRF token from a form submission.
 * @param string $token
 * @return bool
 */
function validateCSRFToken(string $token): bool {
    initSession();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// ============================================================
// Authentication Helpers
// ============================================================

/**
 * Check if user is logged in.
 * @return bool
 */
function isLoggedIn(): bool {
    initSession();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get the current user's data from session.
 * @return array|null
 */
function getCurrentUser(): ?array {
    initSession();
    if (!isLoggedIn()) return null;
    return [
        'id'        => $_SESSION['user_id'],
        'username'  => $_SESSION['username'],
        'full_name' => $_SESSION['full_name'],
        'role'      => $_SESSION['role'],
        'email'     => $_SESSION['email']
    ];
}

/**
 * Check if the current user has a specific role.
 * @param string $role
 * @return bool
 */
function hasRole(string $role): bool {
    initSession();
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Check if the current user is an admin.
 * @return bool
 */
function isAdmin(): bool {
    return hasRole('admin');
}

// ============================================================
// Output & Escaping
// ============================================================

/**
 * Escape output for HTML display.
 * @param string|null $value
 * @return string
 */
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Format a number as currency.
 * @param float|int|string|null $amount
 * @return string
 */
function formatCurrency($amount): string {
    return '$' . number_format((float)($amount ?? 0), 2);
}

/**
 * Format a number with commas.
 * @param int|float|string|null $number
 * @param int $decimals
 * @return string
 */
function formatNumber($number, int $decimals = 0): string {
    return number_format((float)($number ?? 0), $decimals);
}

/**
 * Format a percentage.
 * @param float|string|null $value
 * @param int $decimals
 * @return string
 */
function formatPercent($value, int $decimals = 1): string {
    return number_format((float)($value ?? 0), $decimals) . '%';
}

/**
 * Format a date for display.
 * @param string|null $date
 * @param string $format
 * @return string
 */
function formatDate(?string $date, string $format = 'M d, Y'): string {
    if (empty($date)) return 'N/A';
    return date($format, strtotime($date));
}

// ============================================================
// Flash Messages
// ============================================================

/**
 * Set a flash message.
 * @param string $type (success, danger, warning, info)
 * @param string $message
 */
function setFlash(string $type, string $message): void {
    initSession();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear the flash message.
 * @return array|null
 */
function getFlash(): ?array {
    initSession();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Render flash message HTML.
 * @return string
 */
function renderFlash(): string {
    $flash = getFlash();
    if (!$flash) return '';
    
    $type = e($flash['type']);
    $message = e($flash['message']);
    return "<div class=\"alert alert-{$type} alert-dismissible fade show\" role=\"alert\">
        {$message}
        <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
    </div>";
}

// ============================================================
// Validation Helpers
// ============================================================

/**
 * Validate an email address.
 * @param string $email
 * @return bool
 */
function isValidEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Check if a value is a positive number.
 * @param mixed $value
 * @return bool
 */
function isPositiveNumber($value): bool {
    return is_numeric($value) && is_finite((float)$value) && (float)$value >= 0;
}

/**
 * Validate a date string.
 * @param string $date
 * @param string $format
 * @return bool
 */
function isValidDate(string $date, string $format = 'Y-m-d'): bool {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Sanitize a string input.
 * @param string|null $value
 * @return string
 */
function sanitize(?string $value): string {
    return trim(strip_tags($value ?? ''));
}

// ============================================================
// URL & Navigation Helpers
// ============================================================

/**
 * Generate a URL relative to the app base.
 * @param string $path
 * @return string
 */
function url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * Redirect to a URL.
 * @param string $path
 */
function redirect(string $path): void {
    header('Location: ' . url($path));
    exit;
}

/**
 * Check if current page matches a path (for active nav highlighting).
 * @param string $path
 * @return string
 */
function isActive(string $path): string {
    $currentPage = basename($_SERVER['PHP_SELF'], '.php');
    $checkPage = basename($path, '.php');
    
    // Also check directory
    $currentDir = basename(dirname($_SERVER['PHP_SELF']));
    
    if ($currentPage === $checkPage || $currentDir === $path) {
        return 'active';
    }
    return '';
}

// ============================================================
// Status Badge Helper
// ============================================================

/**
 * Get a Bootstrap badge class for a campaign status.
 * @param string $status
 * @return string
 */
function getStatusBadge(string $status): string {
    $badges = [
        'draft'     => 'bg-secondary',
        'active'    => 'bg-success',
        'paused'    => 'bg-warning text-dark',
        'completed' => 'bg-primary',
        'cancelled' => 'bg-danger',
    ];
    $class = $badges[$status] ?? 'bg-secondary';
    return '<span class="badge ' . $class . '">' . ucfirst(e($status)) . '</span>';
}

/**
 * Get a Bootstrap badge class for a lead status.
 * @param string $status
 * @return string
 */
function getLeadStatusBadge(string $status): string {
    $badges = [
        'new'         => 'bg-info text-dark',
        'contacted'   => 'bg-secondary',
        'qualified'   => 'bg-primary',
        'proposal'    => 'bg-warning text-dark',
        'negotiation' => 'bg-purple',
        'won'         => 'bg-success',
        'lost'        => 'bg-danger',
    ];
    $class = $badges[$status] ?? 'bg-secondary';
    $label = ucfirst(str_replace('_', ' ', e($status)));
    return '<span class="badge ' . $class . '">' . $label . '</span>';
}

// ============================================================
// Pagination Helper
// ============================================================

/**
 * Calculate pagination values.
 * @param int $totalRecords
 * @param int $currentPage
 * @param int $perPage
 * @return array
 */
function paginate(int $totalRecords, int $currentPage = 1, int $perPage = RECORDS_PER_PAGE): array {
    $totalPages = max(1, ceil($totalRecords / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    
    return [
        'total'       => $totalRecords,
        'per_page'    => $perPage,
        'current'     => $currentPage,
        'total_pages' => $totalPages,
        'offset'      => $offset,
    ];
}
