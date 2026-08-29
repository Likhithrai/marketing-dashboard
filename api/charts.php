<?php
/**
 * Charts API Endpoint
 * Returns chart data as JSON for the 5 interactive Chart.js charts.
 * 
 * Query parameter: ?chart=<chart_name>
 * Available charts:
 *   1. performance_comparison
 *   2. revenue_by_campaign
 *   3. leads_by_campaign
 *   4. monthly_revenue
 *   5. conversion_rate
 */

require_once __DIR__ . '/../auth/guard.php';
requireLogin();

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$chart = $_GET['chart'] ?? '';

try {
    $db = getDB();

    switch ($chart) {
        // ==================================================
        // Chart 1: Campaign Performance Comparison
        // Grouped bar chart: clicks, leads, conversions per campaign
        // ==================================================
        case 'performance_comparison':
            $stmt = $db->query('
                SELECT c.name, 
                       COALESCE(SUM(p.clicks), 0) as total_clicks,
                       COALESCE(SUM(p.leads), 0) as total_leads,
                       COALESCE(SUM(p.conversions), 0) as total_conversions
                FROM campaigns c
                LEFT JOIN campaign_performance p ON c.id = p.campaign_id
                GROUP BY c.id, c.name
                ORDER BY total_clicks DESC
                LIMIT 8
            ');
            $rows = $stmt->fetchAll();

            $data = [
                'labels' => array_column($rows, 'name'),
                'datasets' => [
                    [
                        'label' => 'Clicks',
                        'data' => array_map('intval', array_column($rows, 'total_clicks')),
                    ],
                    [
                        'label' => 'Leads',
                        'data' => array_map('intval', array_column($rows, 'total_leads')),
                    ],
                    [
                        'label' => 'Conversions',
                        'data' => array_map('intval', array_column($rows, 'total_conversions')),
                    ],
                ]
            ];
            break;

        // ==================================================
        // Chart 2: Revenue by Campaign (Doughnut)
        // ==================================================
        case 'revenue_by_campaign':
            $stmt = $db->query('
                SELECT c.name, COALESCE(SUM(p.revenue), 0) as total_revenue
                FROM campaigns c
                LEFT JOIN campaign_performance p ON c.id = p.campaign_id
                GROUP BY c.id, c.name
                HAVING total_revenue > 0
                ORDER BY total_revenue DESC
                LIMIT 8
            ');
            $rows = $stmt->fetchAll();

            $data = [
                'labels' => array_column($rows, 'name'),
                'datasets' => [[
                    'data' => array_map('floatval', array_column($rows, 'total_revenue')),
                ]]
            ];
            break;

        // ==================================================
        // Chart 3: Leads by Campaign (Horizontal Bar)
        // ==================================================
        case 'leads_by_campaign':
            $stmt = $db->query('
                SELECT c.name, COALESCE(SUM(p.leads), 0) as total_leads
                FROM campaigns c
                LEFT JOIN campaign_performance p ON c.id = p.campaign_id
                GROUP BY c.id, c.name
                HAVING total_leads > 0
                ORDER BY total_leads DESC
                LIMIT 8
            ');
            $rows = $stmt->fetchAll();

            $data = [
                'labels' => array_column($rows, 'name'),
                'datasets' => [[
                    'label' => 'Leads',
                    'data' => array_map('intval', array_column($rows, 'total_leads')),
                ]]
            ];
            break;

        // ==================================================
        // Chart 4: Monthly Revenue Trend (Line)
        // ==================================================
        case 'monthly_revenue':
            $stmt = $db->query("
                SELECT DATE_FORMAT(record_date, '%Y-%m') as month,
                       SUM(revenue) as total_revenue,
                       SUM(cost) as total_cost
                FROM campaign_performance
                GROUP BY month
                ORDER BY month ASC
            ");
            $rows = $stmt->fetchAll();

            // Format month labels (e.g., "Jun 2025")
            $labels = array_map(function ($row) {
                return date('M Y', strtotime($row['month'] . '-01'));
            }, $rows);

            $data = [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Revenue',
                        'data' => array_map('floatval', array_column($rows, 'total_revenue')),
                    ],
                    [
                        'label' => 'Cost',
                        'data' => array_map('floatval', array_column($rows, 'total_cost')),
                    ]
                ]
            ];
            break;

        // ==================================================
        // Chart 5: Conversion Rate by Campaign (Bar)
        // Formula: (conversions / leads) * 100
        // ==================================================
        case 'conversion_rate':
            $stmt = $db->query('
                SELECT c.name,
                       COALESCE(SUM(p.conversions), 0) as total_conversions,
                       COALESCE(SUM(p.leads), 0) as total_leads
                FROM campaigns c
                LEFT JOIN campaign_performance p ON c.id = p.campaign_id
                GROUP BY c.id, c.name
                HAVING total_leads > 0
                ORDER BY c.name
            ');
            $rows = $stmt->fetchAll();

            $rates = array_map(function ($row) {
                return $row['total_leads'] > 0 
                    ? round(($row['total_conversions'] / $row['total_leads']) * 100, 2) 
                    : 0;
            }, $rows);

            $data = [
                'labels' => array_column($rows, 'name'),
                'datasets' => [[
                    'label' => 'Conversion Rate (%)',
                    'data' => $rates,
                ]]
            ];
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid chart parameter.']);
            exit;
    }

    echo json_encode(['success' => true, 'data' => $data]);

} catch (PDOException $e) {
    error_log('Charts API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to load chart data.']);
}
