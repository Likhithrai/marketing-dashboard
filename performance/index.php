<?php
/**
 * Campaign Performance — List/Dashboard
 */

require_once __DIR__ . '/../auth/guard.php';
requireLogin();
require_once __DIR__ . '/../config/database.php';

$db = getDB();

$campaignFilter = (int)($_GET['campaign_id'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));

$campaignsStmt = $db->query('SELECT id, name FROM campaigns ORDER BY name');
$campaignsList = $campaignsStmt->fetchAll();

$where = '';
$params = [];
if ($campaignFilter > 0) {
    $where = 'WHERE p.campaign_id = :campaign_id';
    $params[':campaign_id'] = $campaignFilter;
}

$countStmt = $db->prepare("SELECT COUNT(*) FROM campaign_performance p {$where}");
$countStmt->execute($params);
$totalRecords = $countStmt->fetchColumn();
$pagination = paginate($totalRecords, $page);

$sql = "SELECT p.*, c.name as campaign_name 
        FROM campaign_performance p 
        JOIN campaigns c ON p.campaign_id = c.id 
        {$where} 
        ORDER BY p.record_date DESC 
        LIMIT :limit OFFSET :offset";
$stmt = $db->prepare($sql);
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue(':limit', $pagination['per_page'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
$stmt->execute();
$records = $stmt->fetchAll();

$pageTitle = 'Performance';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-bar-chart-line me-2"></i>Campaign Performance</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url('dashboard.php') ?>">Dashboard</a></li>
            <li class="breadcrumb-item active">Performance</li>
        </ol></nav>
    </div>
    <a href="<?= url('performance/create.php') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Record</a>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Campaign</label>
            <select name="campaign_id" class="form-select">
                <option value="">All Campaigns</option>
                <?php foreach ($campaignsList as $camp): ?>
                    <option value="<?= $camp['id'] ?>" <?= $campaignFilter == $camp['id'] ? 'selected' : '' ?>><?= e($camp['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
    </form>
</div>

<div class="table-container">
    <?php if (empty($records)): ?>
        <div class="empty-state"><i class="bi bi-bar-chart-line"></i><h5>No performance records</h5></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead><tr>
                    <th>Campaign</th><th>Date</th><th>Impressions</th><th>Clicks</th>
                    <th>Leads</th><th>Conversions</th><th>Revenue</th><th>Cost</th>
                    <th>CTR</th><th>Conv. Rate</th><th>CPL</th><th>ROI</th><th>Actions</th>
                </tr></thead>
                <tbody>
                    <?php foreach ($records as $r): 
                        $ctr = $r['impressions'] > 0 ? round(($r['clicks']/$r['impressions'])*100, 2) : 0;
                        $conversionRate = $r['leads'] > 0 ? round(($r['conversions']/$r['leads'])*100, 2) : 0;
                        $costPerLead = $r['leads'] > 0 ? round($r['cost']/$r['leads'], 2) : 0;
                        $roi = $r['cost'] > 0 ? round((($r['revenue']-$r['cost'])/$r['cost'])*100, 1) : 0;
                    ?>
                        <tr>
                            <td><a href="<?= url('campaigns/view.php?id='.$r['campaign_id']) ?>"><?= e($r['campaign_name']) ?></a></td>
                            <td><?= formatDate($r['record_date']) ?></td>
                            <td><?= formatNumber($r['impressions']) ?></td>
                            <td><?= formatNumber($r['clicks']) ?></td>
                            <td><?= formatNumber($r['leads']) ?></td>
                            <td><?= formatNumber($r['conversions']) ?></td>
                            <td class="text-success"><?= formatCurrency($r['revenue']) ?></td>
                            <td class="text-danger"><?= formatCurrency($r['cost']) ?></td>
                            <td><?= formatPercent($ctr) ?></td>
                            <td><?= formatPercent($conversionRate) ?></td>
                            <td><?= formatCurrency($costPerLead) ?></td>
                            <td style="color:<?= $roi >= 0 ? 'var(--accent-teal)' : 'var(--accent-red)' ?>"><?= formatPercent($roi) ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="<?= url('performance/edit.php?id='.$r['id']) ?>" class="btn btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                                    <?php if (isAdmin()): ?><a href="<?= url('performance/delete.php?id='.$r['id'].'&csrf_token='.generateCSRFToken()) ?>" class="btn btn-outline-danger btn-action" data-confirm="Delete this record?"><i class="bi bi-trash"></i></a><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($pagination['total_pages'] > 1): ?>
            <nav class="d-flex justify-content-between align-items-center p-3">
                <small class="text-muted">Showing <?= $pagination['offset']+1 ?>–<?= min($pagination['offset']+$pagination['per_page'], $totalRecords) ?> of <?= $totalRecords ?></small>
                <ul class="pagination mb-0">
                    <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                        <li class="page-item <?= $i === $pagination['current'] ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&campaign_id=<?= $campaignFilter ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
