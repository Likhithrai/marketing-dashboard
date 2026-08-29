<?php
/**
 * Main Dashboard
 * Displays 6 KPI cards and 5 interactive charts.
 * KPI data and chart data are fetched via AJAX from API endpoints.
 */

require_once __DIR__ . '/auth/guard.php';
requireLogin();

$pageTitle = 'Dashboard';
$pageScripts = ['assets/js/dashboard.js'];

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active">Marketing Overview</li>
            </ol>
        </nav>
    </div>
    <div>
        <span class="text-muted" style="font-size: 0.85rem;">
            <i class="bi bi-calendar3 me-1"></i><?= date('F d, Y') ?>
        </span>
    </div>
</div>

<!-- 6 KPI Cards -->
<div class="row g-3 mb-4" id="kpiContainer">
    <!-- KPI 1: Total Campaigns -->
    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6">
        <div class="kpi-card kpi-primary card">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon">
                    <i class="bi bi-megaphone"></i>
                </div>
                <div>
                    <div class="kpi-label">Total Campaigns</div>
                    <div class="kpi-value" id="kpiTotalCampaigns">—</div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI 2: Active Campaigns -->
    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6">
        <div class="kpi-card kpi-success card">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon">
                    <i class="bi bi-lightning-charge"></i>
                </div>
                <div>
                    <div class="kpi-label">Active Campaigns</div>
                    <div class="kpi-value" id="kpiActiveCampaigns">—</div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI 3: Total Leads -->
    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6">
        <div class="kpi-card kpi-warning card">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="kpi-label">Total Leads</div>
                    <div class="kpi-value" id="kpiTotalLeads">—</div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI 4: Total Conversions -->
    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6">
        <div class="kpi-card kpi-danger card">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon">
                    <i class="bi bi-trophy"></i>
                </div>
                <div>
                    <div class="kpi-label">Total Conversions</div>
                    <div class="kpi-value" id="kpiTotalConversions">—</div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI 5: Conversion Rate -->
    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6">
        <div class="kpi-card kpi-purple card">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon">
                    <i class="bi bi-percent"></i>
                </div>
                <div>
                    <div class="kpi-label">Conversion Rate</div>
                    <div class="kpi-value" id="kpiConversionRate">—</div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI 6: Total Revenue -->
    <div class="col-xl-2 col-lg-4 col-md-4 col-sm-6">
        <div class="kpi-card kpi-info card">
            <div class="d-flex align-items-center gap-3">
                <div class="kpi-icon">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div>
                    <div class="kpi-label">Total Revenue</div>
                    <div class="kpi-value" id="kpiTotalRevenue">—</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 1: Two charts side by side -->
<div class="row g-3 mb-4">
    <!-- Chart 1: Campaign Performance Comparison -->
    <div class="col-lg-8">
        <div class="card chart-card">
            <div class="chart-title">
                <i class="bi bi-bar-chart me-2"></i>Campaign Performance Comparison
            </div>
            <div class="chart-container">
                <canvas id="chartPerformanceComparison"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 2: Revenue by Campaign -->
    <div class="col-lg-4">
        <div class="card chart-card">
            <div class="chart-title">
                <i class="bi bi-pie-chart me-2"></i>Revenue by Campaign
            </div>
            <div class="chart-container">
                <canvas id="chartRevenueByCampaign"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 2: Three charts -->
<div class="row g-3 mb-4">
    <!-- Chart 3: Leads by Campaign -->
    <div class="col-lg-4">
        <div class="card chart-card">
            <div class="chart-title">
                <i class="bi bi-bar-chart-steps me-2"></i>Leads by Campaign
            </div>
            <div class="chart-container">
                <canvas id="chartLeadsByCampaign"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 4: Monthly Revenue Trend -->
    <div class="col-lg-4">
        <div class="card chart-card">
            <div class="chart-title">
                <i class="bi bi-graph-up me-2"></i>Monthly Revenue Trend
            </div>
            <div class="chart-container">
                <canvas id="chartMonthlyRevenue"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 5: Conversion Rate by Campaign -->
    <div class="col-lg-4">
        <div class="card chart-card">
            <div class="chart-title">
                <i class="bi bi-speedometer me-2"></i>Conversion Rate by Campaign
            </div>
            <div class="chart-container">
                <canvas id="chartConversionRate"></canvas>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
