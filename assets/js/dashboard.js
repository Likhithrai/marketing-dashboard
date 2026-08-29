/**
 * Dashboard JavaScript
 * Fetches KPI data and chart data from API endpoints,
 * then renders 6 KPI cards and 5 Chart.js charts.
 */

document.addEventListener('DOMContentLoaded', function () {
    loadKPIs();
    loadAllCharts();
});

/* ============================================================
   KPI Cards — Load from /api/kpi.php
   ============================================================ */
async function loadKPIs() {
    try {
        const response = await fetchJSON(BASE_URL + '/api/kpi.php');
        if (!response.success) throw new Error('KPI fetch failed');

        const d = response.data;
        document.getElementById('kpiTotalCampaigns').textContent = formatNumber(d.total_campaigns);
        document.getElementById('kpiActiveCampaigns').textContent = formatNumber(d.active_campaigns);
        document.getElementById('kpiTotalLeads').textContent = formatNumber(d.total_leads);
        document.getElementById('kpiTotalConversions').textContent = formatNumber(d.total_conversions);
        document.getElementById('kpiConversionRate').textContent = formatPercent(d.conversion_rate);
        document.getElementById('kpiTotalRevenue').textContent = formatCurrency(d.total_revenue);
    } catch (error) {
        console.error('Failed to load KPIs:', error);
    }
}

/* ============================================================
   Charts — Load all 5 from /api/charts.php
   ============================================================ */
async function loadAllCharts() {
    await Promise.all([
        loadPerformanceComparison(),
        loadRevenueByCampaign(),
        loadLeadsByCampaign(),
        loadMonthlyRevenue(),
        loadConversionRate()
    ]);
}

/* ----------------------------------------------------------
   Chart 1: Campaign Performance Comparison (Grouped Bar)
   ---------------------------------------------------------- */
async function loadPerformanceComparison() {
    try {
        const response = await fetchJSON(BASE_URL + '/api/charts.php?chart=performance_comparison');
        if (!response.success) return;

        const chartData = response.data;
        const ctx = document.getElementById('chartPerformanceComparison').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: truncateLabels(chartData.labels),
                datasets: [
                    {
                        label: chartData.datasets[0].label,
                        data: chartData.datasets[0].data,
                        backgroundColor: CHART_COLORS.primary,
                    },
                    {
                        label: chartData.datasets[1].label,
                        data: chartData.datasets[1].data,
                        backgroundColor: CHART_COLORS.teal,
                    },
                    {
                        label: chartData.datasets[2].label,
                        data: chartData.datasets[2].data,
                        backgroundColor: CHART_COLORS.orange,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return ctx.dataset.label + ': ' + formatNumber(ctx.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: val => formatNumber(val) }
                    },
                    x: {
                        ticks: { maxRotation: 45 }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Chart 1 error:', error);
    }
}

/* ----------------------------------------------------------
   Chart 2: Revenue by Campaign (Doughnut)
   ---------------------------------------------------------- */
async function loadRevenueByCampaign() {
    try {
        const response = await fetchJSON(BASE_URL + '/api/charts.php?chart=revenue_by_campaign');
        if (!response.success) return;

        const chartData = response.data;
        const ctx = document.getElementById('chartRevenueByCampaign').getContext('2d');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: truncateLabels(chartData.labels),
                datasets: [{
                    data: chartData.datasets[0].data,
                    backgroundColor: CHART_COLOR_PALETTE,
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { size: 11 }, padding: 12 }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return ctx.label + ': ' + formatCurrency(ctx.raw);
                            }
                        }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Chart 2 error:', error);
    }
}

/* ----------------------------------------------------------
   Chart 3: Leads by Campaign (Horizontal Bar)
   ---------------------------------------------------------- */
async function loadLeadsByCampaign() {
    try {
        const response = await fetchJSON(BASE_URL + '/api/charts.php?chart=leads_by_campaign');
        if (!response.success) return;

        const chartData = response.data;
        const ctx = document.getElementById('chartLeadsByCampaign').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: truncateLabels(chartData.labels),
                datasets: [{
                    label: 'Leads',
                    data: chartData.datasets[0].data,
                    backgroundColor: CHART_COLORS.teal,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return 'Leads: ' + formatNumber(ctx.raw);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { callback: val => formatNumber(val) }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Chart 3 error:', error);
    }
}

/* ----------------------------------------------------------
   Chart 4: Monthly Revenue Trend (Line)
   ---------------------------------------------------------- */
async function loadMonthlyRevenue() {
    try {
        const response = await fetchJSON(BASE_URL + '/api/charts.php?chart=monthly_revenue');
        if (!response.success) return;

        const chartData = response.data;
        const ctx = document.getElementById('chartMonthlyRevenue').getContext('2d');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Revenue',
                        data: chartData.datasets[0].data,
                        borderColor: CHART_COLORS.primary,
                        backgroundColor: 'rgba(67, 97, 238, 0.1)',
                        fill: true,
                        pointBackgroundColor: CHART_COLORS.primary,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                    },
                    {
                        label: 'Cost',
                        data: chartData.datasets[1].data,
                        borderColor: CHART_COLORS.red,
                        backgroundColor: 'rgba(239, 71, 111, 0.05)',
                        fill: true,
                        pointBackgroundColor: CHART_COLORS.red,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return ctx.dataset.label + ': ' + formatCurrency(ctx.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: val => formatCurrency(val) }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Chart 4 error:', error);
    }
}

/* ----------------------------------------------------------
   Chart 5: Conversion Rate by Campaign (Bar)
   ---------------------------------------------------------- */
async function loadConversionRate() {
    try {
        const response = await fetchJSON(BASE_URL + '/api/charts.php?chart=conversion_rate');
        if (!response.success) return;

        const chartData = response.data;
        const ctx = document.getElementById('chartConversionRate').getContext('2d');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: truncateLabels(chartData.labels),
                datasets: [{
                    label: 'Conversion Rate (%)',
                    data: chartData.datasets[0].data,
                    backgroundColor: CHART_COLOR_PALETTE,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return 'Conversion Rate: ' + formatPercent(ctx.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: val => val + '%' }
                    },
                    x: {
                        ticks: { maxRotation: 45 }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Chart 5 error:', error);
    }
}

/* ============================================================
   Helpers
   ============================================================ */

/**
 * Truncate long campaign names for chart labels.
 */
function truncateLabels(labels, maxLen = 20) {
    return labels.map(label => 
        label.length > maxLen ? label.substring(0, maxLen) + '…' : label
    );
}

// Base URL (set from PHP)
// An empty configured base URL is valid for the PHP built-in server.
// Only infer a path when the meta tag itself is absent.
const BASE_URL = document.querySelector('meta[name="base-url"]')?.content
    ?? window.location.pathname.split('/').slice(0, -1).join('/').replace(/\/+$/, '');
