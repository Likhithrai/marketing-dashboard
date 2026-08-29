<?php
/** Aggregation and reporting queries shared by the dashboard modules. */
require_once __DIR__ . '/../config/database.php';

function dateRange(array $input): array {
    $from = sanitize($input['date_from'] ?? date('Y-m-01'));
    $to = sanitize($input['date_to'] ?? date('Y-m-d'));
    if (!isValidDate($from) || !isValidDate($to) || $from > $to) {
        return [date('Y-m-01'), date('Y-m-d')];
    }
    return [$from, $to];
}

function campaignMetrics(PDO $db, int $campaignId): ?array {
    $sql = 'SELECT c.id, c.name, c.channel, c.status, COALESCE(SUM(p.impressions),0) impressions,
        COALESCE(SUM(p.clicks),0) clicks, COALESCE(SUM(p.leads),0) leads, COALESCE(SUM(p.conversions),0) conversions,
        COALESCE(SUM(p.revenue),0) revenue, COALESCE(SUM(p.cost),0) cost
        FROM campaigns c LEFT JOIN campaign_performance p ON p.campaign_id=c.id WHERE c.id=:id GROUP BY c.id';
    $stmt = $db->prepare($sql); $stmt->execute([':id' => $campaignId]); $row = $stmt->fetch();
    if (!$row) return null;
    $row['ctr'] = $row['impressions'] ? round($row['clicks'] / $row['impressions'] * 100, 2) : 0;
    $row['conversion_rate'] = $row['leads'] ? round($row['conversions'] / $row['leads'] * 100, 2) : 0;
    $row['cost_per_lead'] = $row['leads'] ? round($row['cost'] / $row['leads'], 2) : 0;
    $row['roi'] = $row['cost'] ? round(($row['revenue'] - $row['cost']) / $row['cost'] * 100, 2) : 0;
    return $row;
}

function reportRows(PDO $db, string $type, string $from, string $to): array {
    if ($type === 'customer_lead') {
        $stmt=$db->prepare('SELECT cu.name,cu.email,cu.company,cu.industry,cu.location,cu.lead_source,cu.lead_status,COALESCE(c.name,"Unassigned") campaign,cu.created_at FROM customers cu LEFT JOIN campaigns c ON c.id=cu.campaign_id WHERE DATE(cu.created_at) BETWEEN :f AND :t ORDER BY cu.created_at DESC');
        $stmt->execute([':f'=>$from, ':t'=>$to]); return $stmt->fetchAll();
    }
    if ($type === 'monthly_summary') {
        $stmt=$db->prepare("SELECT DATE_FORMAT(record_date, '%Y-%m') month, SUM(impressions) impressions,SUM(clicks) clicks,SUM(leads) leads,SUM(conversions) conversions,SUM(revenue) revenue,SUM(cost) cost, SUM(revenue)-SUM(cost) net_profit, CASE WHEN SUM(cost)>0 THEN ROUND((SUM(revenue)-SUM(cost))/SUM(cost)*100,2) ELSE 0 END roi FROM campaign_performance WHERE record_date BETWEEN :f AND :t GROUP BY month ORDER BY month");
        $stmt->execute([':f'=>$from, ':t'=>$to]); return $stmt->fetchAll();
    }
    if ($type === 'revenue') {
        $stmt=$db->prepare('SELECT c.name campaign,c.channel,SUM(p.revenue) revenue,SUM(p.cost) cost,SUM(p.revenue)-SUM(p.cost) net_profit,CASE WHEN SUM(p.cost)>0 THEN ROUND((SUM(p.revenue)-SUM(p.cost))/SUM(p.cost)*100,2) ELSE 0 END roi FROM campaign_performance p JOIN campaigns c ON c.id=p.campaign_id WHERE p.record_date BETWEEN :f AND :t GROUP BY c.id,c.name,c.channel ORDER BY revenue DESC');
        $stmt->execute([':f'=>$from, ':t'=>$to]); return $stmt->fetchAll();
    }
    $stmt=$db->prepare('SELECT c.name campaign,c.channel,c.status,SUM(p.impressions) impressions,SUM(p.clicks) clicks,SUM(p.leads) leads,SUM(p.conversions) conversions,SUM(p.revenue) revenue,SUM(p.cost) cost, CASE WHEN SUM(p.impressions)>0 THEN ROUND(SUM(p.clicks)/SUM(p.impressions)*100,2) ELSE 0 END ctr, CASE WHEN SUM(p.leads)>0 THEN ROUND(SUM(p.conversions)/SUM(p.leads)*100,2) ELSE 0 END conversion_rate, CASE WHEN SUM(p.leads)>0 THEN ROUND(SUM(p.cost)/SUM(p.leads),2) ELSE 0 END cost_per_lead, CASE WHEN SUM(p.cost)>0 THEN ROUND((SUM(p.revenue)-SUM(p.cost))/SUM(p.cost)*100,2) ELSE 0 END roi FROM campaign_performance p JOIN campaigns c ON c.id=p.campaign_id WHERE p.record_date BETWEEN :f AND :t GROUP BY c.id,c.name,c.channel,c.status ORDER BY revenue DESC');
    $stmt->execute([':f'=>$from, ':t'=>$to]); return $stmt->fetchAll();
}
