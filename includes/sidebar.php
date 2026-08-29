<?php
/**
 * Sidebar Navigation
 * Responsive sidebar with links to all 5 campaign modules.
 */
?>
<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-content">
        <!-- Navigation -->
        <nav class="sidebar-nav">
            <div class="nav-section-title">Main</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= isActive('dashboard') ?>" href="<?= url('dashboard.php') ?>">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>

            <div class="nav-section-title">Modules</div>
            <ul class="nav flex-column">
                <!-- Module 1: Campaign Management -->
                <li class="nav-item">
                    <a class="nav-link <?= isActive('campaigns') ?>" href="<?= url('campaigns/') ?>">
                        <i class="bi bi-megaphone"></i>
                        <span>Campaigns</span>
                    </a>
                </li>

                <!-- Module 2: Customer/Lead Management -->
                <li class="nav-item">
                    <a class="nav-link <?= isActive('customers') ?>" href="<?= url('customers/') ?>">
                        <i class="bi bi-people"></i>
                        <span>Customers & Leads</span>
                    </a>
                </li>

                <!-- Module 3: Campaign Performance -->
                <li class="nav-item">
                    <a class="nav-link <?= isActive('performance') ?>" href="<?= url('performance/') ?>">
                        <i class="bi bi-bar-chart-line"></i>
                        <span>Performance</span>
                    </a>
                </li>

                <!-- Module 4: Reports -->
                <li class="nav-item">
                    <a class="nav-link <?= isActive('reports') ?>" href="<?= url('reports/') ?>">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Reports</span>
                    </a>
                </li>

                <!-- Module 5: Marketing Insights -->
                <li class="nav-item">
                    <a class="nav-link <?= isActive('insights') ?>" href="<?= url('insights/') ?>">
                        <i class="bi bi-lightbulb"></i>
                        <span>AI Insights</span>
                    </a>
                </li>
            </ul>

            <div class="nav-section-title">Data</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= isActive('imports') ?>" href="<?= url('imports/') ?>">
                        <i class="bi bi-cloud-upload"></i>
                        <span>Import Data</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('api/export.php') ?>">
                        <i class="bi bi-cloud-download"></i>
                        <span>Export Data</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Sidebar Footer -->
        <div class="sidebar-footer">
            <small class="text-muted">&copy; <?= date('Y') ?> <?= e(APP_NAME) ?></small>
        </div>
    </div>
</aside>

<!-- Main Content Wrapper Start -->
<main class="main-content" id="mainContent">
    <div class="container-fluid py-4">
        <!-- Flash Messages -->
        <?= renderFlash() ?>
