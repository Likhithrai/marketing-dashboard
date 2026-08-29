<?php
/**
 * Campaign — Edit
 */

require_once __DIR__ . '/../auth/guard.php';
requireLogin();

require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) { setFlash('danger', 'Invalid campaign.'); redirect('campaigns/'); }

$db = getDB();
$stmt = $db->prepare('SELECT * FROM campaigns WHERE id = :id');
$stmt->execute([':id' => $id]);
$campaign = $stmt->fetch();

if (!$campaign) { setFlash('danger', 'Campaign not found.'); redirect('campaigns/'); }

$errors = [];
$old = $campaign;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid request.');
        redirect('campaigns/edit.php?id=' . $id);
    }

    $old = array_merge($campaign, $_POST);
    $name       = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $status     = sanitize($_POST['status'] ?? 'draft');
    $channel    = sanitize($_POST['channel'] ?? '');
    $budget     = $_POST['budget'] ?? '';
    $startDate  = sanitize($_POST['start_date'] ?? '');
    $endDate    = sanitize($_POST['end_date'] ?? '');

    if (empty($name)) $errors[] = 'Campaign name is required.';
    if (empty($channel)) $errors[] = 'Channel is required.';
    if (!in_array($status, CAMPAIGN_STATUSES)) $errors[] = 'Invalid status.';
    if (!isPositiveNumber($budget)) $errors[] = 'Budget must be a positive number.';
    if (empty($startDate) || !isValidDate($startDate)) $errors[] = 'Valid start date is required.';
    if (!empty($endDate) && !isValidDate($endDate)) $errors[] = 'Invalid end date.';
    if (!empty($endDate) && !empty($startDate) && $endDate < $startDate) $errors[] = 'End date must be after start date.';

    if (empty($errors)) {
        $stmt = $db->prepare('UPDATE campaigns SET name=:name, description=:desc, status=:status, channel=:channel, budget=:budget, start_date=:start_date, end_date=:end_date WHERE id=:id');
        $stmt->execute([
            ':name' => $name, ':desc' => $description, ':status' => $status,
            ':channel' => $channel, ':budget' => (float)$budget,
            ':start_date' => $startDate, ':end_date' => !empty($endDate) ? $endDate : null,
            ':id' => $id
        ]);
        setFlash('success', 'Campaign updated successfully.');
        redirect('campaigns/view.php?id=' . $id);
    }
}

$pageTitle = 'Edit: ' . $campaign['name'];
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-pencil me-2"></i>Edit Campaign</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('dashboard.php') ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url('campaigns/') ?>">Campaigns</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">Campaign Details</div>
    <div class="card-body">
        <form method="POST">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Campaign Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required value="<?= e($old['name']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <?php foreach (CAMPAIGN_STATUSES as $s): ?>
                            <option value="<?= e($s) ?>" <?= $old['status'] === $s ? 'selected' : '' ?>><?= ucfirst(e($s)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Channel <span class="text-danger">*</span></label>
                    <select name="channel" class="form-select" required>
                        <option value="">Select Channel</option>
                        <?php foreach (MARKETING_CHANNELS as $ch): ?>
                            <option value="<?= e($ch) ?>" <?= $old['channel'] === $ch ? 'selected' : '' ?>><?= e($ch) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Budget ($)</label>
                    <input type="number" name="budget" class="form-control" step="0.01" min="0" value="<?= e($old['budget']) ?>">
                </div>
                <div class="col-md-4"></div>
                <div class="col-md-4">
                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" required value="<?= e($old['start_date']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="<?= e($old['end_date'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= e($old['description'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update Campaign</button>
                    <a href="<?= url('campaigns/view.php?id=' . $id) ?>" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
