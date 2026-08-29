<?php
/**
 * Campaign Performance — Create Record
 */

require_once __DIR__ . '/../auth/guard.php';
requireLogin();
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$campaignsStmt = $db->query('SELECT id, name FROM campaigns ORDER BY name');
$campaignsList = $campaignsStmt->fetchAll();

$errors = [];
$old = ['campaign_id' => $_GET['campaign_id'] ?? ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) { setFlash('danger', 'Invalid request.'); redirect('performance/create.php'); }

    $old = $_POST;
    $campaignId  = (int)($_POST['campaign_id'] ?? 0);
    $recordDate  = sanitize($_POST['record_date'] ?? '');
    $metricInput = $_POST;
    $impressions = (int)($metricInput['impressions'] ?? 0);
    $clicks      = (int)($metricInput['clicks'] ?? 0);
    $leads       = (int)($metricInput['leads'] ?? 0);
    $conversions = (int)($metricInput['conversions'] ?? 0);
    $revenue     = (float)($metricInput['revenue'] ?? 0);
    $cost        = (float)($metricInput['cost'] ?? 0);

    if ($campaignId <= 0) $errors[] = 'Please select a campaign.';
    if (empty($recordDate) || !isValidDate($recordDate)) $errors[] = 'Valid date is required.';
    foreach (['impressions', 'clicks', 'leads', 'conversions', 'revenue', 'cost'] as $field) {
        if (!isPositiveNumber($metricInput[$field] ?? null)) $errors[] = ucfirst($field) . ' must be a valid non-negative number.';
    }

    // Check for duplicate date+campaign
    if ($campaignId > 0 && !empty($recordDate)) {
        $dupStmt = $db->prepare('SELECT id FROM campaign_performance WHERE campaign_id = :cid AND record_date = :date');
        $dupStmt->execute([':cid' => $campaignId, ':date' => $recordDate]);
        if ($dupStmt->fetch()) $errors[] = 'A performance record already exists for this campaign on this date.';
    }

    if (empty($errors)) {
        $stmt = $db->prepare('INSERT INTO campaign_performance (campaign_id, record_date, impressions, clicks, leads, conversions, revenue, cost) VALUES (:cid,:date,:imp,:clicks,:leads,:conv,:rev,:cost)');
        $stmt->execute([':cid'=>$campaignId,':date'=>$recordDate,':imp'=>$impressions,':clicks'=>$clicks,':leads'=>$leads,':conv'=>$conversions,':rev'=>$revenue,':cost'=>$cost]);
        setFlash('success', 'Performance record added.');
        redirect('performance/');
    }
}

$pageTitle = 'Add Performance Record';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-plus-circle me-2"></i>Add Performance Record</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url('dashboard.php') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= url('performance/') ?>">Performance</a></li>
            <li class="breadcrumb-item active">Add</li>
        </ol></nav>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">Metrics</div>
    <div class="card-body">
        <form method="POST">
            <?= csrfField() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Campaign <span class="text-danger">*</span></label>
                    <select name="campaign_id" class="form-select" required>
                        <option value="">Select Campaign</option>
                        <?php foreach ($campaignsList as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= ($old['campaign_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="record_date" class="form-control" required value="<?= e($old['record_date'] ?? date('Y-m-d')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Impressions</label>
                    <input type="number" name="impressions" class="form-control" min="0" value="<?= e($old['impressions'] ?? '0') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Clicks</label>
                    <input type="number" name="clicks" class="form-control" min="0" value="<?= e($old['clicks'] ?? '0') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Leads</label>
                    <input type="number" name="leads" class="form-control" min="0" value="<?= e($old['leads'] ?? '0') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Conversions</label>
                    <input type="number" name="conversions" class="form-control" min="0" value="<?= e($old['conversions'] ?? '0') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Revenue ($)</label>
                    <input type="number" name="revenue" class="form-control" step="0.01" min="0" value="<?= e($old['revenue'] ?? '0') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Cost ($)</label>
                    <input type="number" name="cost" class="form-control" step="0.01" min="0" value="<?= e($old['cost'] ?? '0') ?>">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Record</button>
                    <a href="<?= url('performance/') ?>" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
