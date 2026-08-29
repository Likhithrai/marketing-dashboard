<?php
/**
 * KPI API Endpoint
 * Returns the 6 dashboard KPI values as JSON.
 * All values are dynamically calculated from the database.
 */

require_once __DIR__ . '/../auth/guard.php';
requireLogin();

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

try {
    $db = getDB();
    
    // KPI 1: Total Campaigns
    $stmt = $db->query('SELECT COUNT(*) as total FROM campaigns');
    $totalCampaigns = $stmt->fetch()['total'];
    
    // KPI 2: Active Campaigns
    $stmt = $db->query("SELECT COUNT(*) as total FROM campaigns WHERE status = 'active'");
    $activeCampaigns = $stmt->fetch()['total'];
    
    // KPI 3: Total Leads (sum of leads from performance data)
    $stmt = $db->query('SELECT COALESCE(SUM(leads), 0) as total FROM campaign_performance');
    $totalLeads = $stmt->fetch()['total'];
    
    // KPI 4: Total Conversions
    $stmt = $db->query('SELECT COALESCE(SUM(conversions), 0) as total FROM campaign_performance');
    $totalConversions = $stmt->fetch()['total'];
    
    // KPI 5: Conversion Rate = (total conversions / total leads) * 100
    $stmt = $db->query('SELECT COALESCE(SUM(conversions), 0) as conversions, COALESCE(SUM(leads), 0) as leads FROM campaign_performance');
    $row = $stmt->fetch();
    $conversionRate = $row['leads'] > 0 ? round(($row['conversions'] / $row['leads']) * 100, 2) : 0;
    
    // KPI 6: Total Revenue
    $stmt = $db->query('SELECT COALESCE(SUM(revenue), 0) as total FROM campaign_performance');
    $totalRevenue = $stmt->fetch()['total'];
    
    echo json_encode([
        'success' => true,
        'data' => [
            'total_campaigns'   => (int)$totalCampaigns,
            'active_campaigns'  => (int)$activeCampaigns,
            'total_leads'       => (int)$totalLeads,
            'total_conversions' => (int)$totalConversions,
            'conversion_rate'   => (float)$conversionRate,
            'total_revenue'     => (float)$totalRevenue
        ]
    ]);
    
} catch (PDOException $e) {
    error_log('KPI API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Failed to load KPI data.']);
}
