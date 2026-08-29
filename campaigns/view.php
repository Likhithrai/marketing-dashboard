<?php
/**
 * Campaign — View Detail
 */

require_once __DIR__ . '/../auth/guard.php';
requireLogin();

require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { setFlash('danger', 'Invalid campaign.'); redirect('campaigns/'); }

$db = getDB();
$stmt = $db->prepare('SELECT c.*, u.full_name as created_by_name FROM campaigns c LEFT JOIN users u ON c.created_by = u.id WHERE c.id = :id');
$stmt->execute([':id' => $id]);
$campaign = $stmt->fetch();

if (!$campaign) { setFlash('danger', 'Campaign not found.'); redirect('campaigns/'); }

// Get performance summary
$perfStmt = $db->prepare('SELECT SUM(impressions) as impressions, SUM(clicks) as clicks, SUM(leads) as leads, SUM(conversions) as conversions, SUM(revenue) as revenue, SUM(cost) as cost FROM campaign_performance WHERE campaign_id = :id');
$perfStmt->execute([':id' => $id]);
$perf = $perfStmt->fetch();

// Get associated customers
$custStmt = $db->prepare('SELECT * FROM customers WHERE campaign_id = :id ORDER BY created_at DESC LIMIT 10');
$custStmt->execute([':id' => $id]);
$customers = $custStmt->fetchAll();

$ctr = ($perf['impressions'] > 0) ? round(($perf['clicks'] / $perf['impressions']) * 100, 2) : 0;
$convRate = ($perf['clicks'] > 0) ? round(($perf['conversions'] / $perf['clicks']) * 100, 2) : 0;
$roi = ($perf['cost'] > 0) ? round((($perf['revenue'] - $perf['cost']) / $perf['cost']) * 100, 2) : 0;
$cpl = ($perf['leads'] > 0) ? round($perf['cost'] / $perf['leads'], 2) : 0;

$pageTitle = $campaign['name'];
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="page-header">
    <div>
        <h1><?= e($campaign['name']) ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('dashboard.php') ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url('campaigns/') ?>">Campaigns</a></li>
                <li class="breadcrumb-item active"><?= e($campaign['name']) ?></li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('campaigns/edit.php?id=' . $id) ?>" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="<?= url('insights/?campaign_id=' . $id) ?>" class="btn btn-outline-secondary"><i class="bi bi-lightbulb me-1"></i>AI Analysis</a>
    </div>
</div>

<!-- Campaign Info + Performance -->
<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">Campaign Details</div>
            <div class="card-body">
                <table class="table table-borderless mb-0" style="font-size:0.85rem;">
                    <tr><td class="text-muted" style="width:40%;">Status</td><td><?= getStatusBadge($campaign['status']) ?></td></tr>
                    <tr><td class="text-muted">Channel</td><td><?= e($campaign['channel']) ?></td></tr>
                    <tr><td class="text-muted">Budget</td><td><?= formatCurrency($campaign['budget']) ?></td></tr>
                    <tr><td class="text-muted">Start Date</td><td><?= formatDate($campaign['start_date']) ?></td></tr>
                    <tr><td class="text-muted">End Date</td><td><?= formatDate($campaign['end_date']) ?></td></tr>
                    <tr><td class="text-muted">Created By</td><td><?= e($campaign['created_by_name'] ?? 'N/A') ?></td></tr>
                    <tr><td class="text-muted">Created</td><td><?= formatDate($campaign['created_at'], 'M d, Y H:i') ?></td></tr>
                </table>
                <?php if ($campaign['description']): ?>
                    <hr>
                    <p class="text-muted mb-0" style="font-size:0.85rem;"><?= nl2br(e($campaign['description'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">Performance Summary</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-4 col-6">
                        <div class="text-muted" style="font-size:0.75rem;">IMPRESSIONS</div>
                        <div class="fw-bold" style="font-size:1.2rem;"><?= formatNumber($perf['impressions']) ?></div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="text-muted" style="font-size:0.75rem;">CLICKS</div>
                        <div class="fw-bold" style="font-size:1.2rem;"><?= formatNumber($perf['clicks']) ?></div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="text-muted" style="font-size:0.75rem;">CTR</div>
                        <div class="fw-bold" style="font-size:1.2rem;"><?= formatPercent($ctr) ?></div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="text-muted" style="font-size:0.75rem;">LEADS</div>
                        <div class="fw-bold" style="font-size:1.2rem;"><?= formatNumber($perf['leads']) ?></div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="text-muted" style="font-size:0.75rem;">CONVERSIONS</div>
                        <div class="fw-bold" style="font-size:1.2rem;"><?= formatNumber($perf['conversions']) ?></div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="text-muted" style="font-size:0.75rem;">CONVERSION RATE</div>
                        <div class="fw-bold" style="font-size:1.2rem;"><?= formatPercent($convRate) ?></div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="text-muted" style="font-size:0.75rem;">REVENUE</div>
                        <div class="fw-bold text-success" style="font-size:1.2rem;"><?= formatCurrency($perf['revenue']) ?></div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="text-muted" style="font-size:0.75rem;">COST</div>
                        <div class="fw-bold text-danger" style="font-size:1.2rem;"><?= formatCurrency($perf['cost']) ?></div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="text-muted" style="font-size:0.75rem;">ROI</div>
                        <div class="fw-bold" style="font-size:1.2rem; color: <?= $roi >= 0 ? 'var(--accent-teal)' : 'var(--accent-red)' ?>;"><?= formatPercent($roi) ?></div>
                    </div>
                    <div class="col-sm-4 col-6">
                        <div class="text-muted" style="font-size:0.75rem;">COST PER LEAD</div>
                        <div class="fw-bold" style="font-size:1.2rem;"><?= formatCurrency($cpl) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Associated Customers -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Associated Leads/Customers</span>
        <a href="<?= url('customers/create.php?campaign_id=' . $id) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus me-1"></i>Add Lead</a>
    </div>
    <?php if (empty($customers)): ?>
        <div class="empty-state py-4">
            <i class="bi bi-people"></i>
            <p>No leads associated with this campaign.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Name</th><th>Email</th><th>Company</th><th>Source</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($customers as $cust): ?>
                        <tr>
                            <td><a href="<?= url('customers/view.php?id=' . $cust['id']) ?>"><?= e($cust['name']) ?></a></td>
                            <td><?= e($cust['email']) ?></td>
                            <td><?= e($cust['company'] ?? '—') ?></td>
                            <td><?= ucfirst(str_replace('_', ' ', e($cust['lead_source']))) ?></td>
                            <td><?= getLeadStatusBadge($cust['lead_status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
