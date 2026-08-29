<?php
/**
 * Header Include
 * HTML head, top navigation bar.
 * 
 * Variables expected:
 * - $pageTitle (string) - Page title
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/functions.php';
initSession();

$currentUser = getCurrentUser();
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . APP_NAME : APP_NAME;
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="base-url" content="<?= e(BASE_URL) ?>">
    <meta name="description" content="Marketing Campaign Analytics Dashboard — Track campaigns, leads, performance metrics, and AI-powered insights.">
    <title><?= e($pageTitle) ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top top-navbar">
        <div class="container-fluid">
            <!-- Sidebar Toggle -->
            <button class="btn btn-link sidebar-toggle me-2" type="button" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center" href="<?= url('dashboard.php') ?>">
                <i class="bi bi-graph-up-arrow me-2"></i>
                <span class="d-none d-md-inline"><?= e(APP_NAME) ?></span>
                <span class="d-inline d-md-none">MAD</span>
            </a>

            <!-- Right Side -->
            <div class="d-flex align-items-center ms-auto">
                <!-- User Dropdown -->
                <?php if ($currentUser): ?>
                <div class="dropdown">
                    <button class="btn btn-link nav-user-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar">
                            <?= strtoupper(substr($currentUser['full_name'], 0, 1)) ?>
                        </div>
                        <span class="d-none d-md-inline ms-2"><?= e($currentUser['full_name']) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <span class="dropdown-item-text">
                                <small class="text-muted">Signed in as</small><br>
                                <strong><?= e($currentUser['username']) ?></strong>
                                <span class="badge bg-primary ms-1"><?= ucfirst(e($currentUser['role'])) ?></span>
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="<?= url('auth/logout.php') ?>">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>
