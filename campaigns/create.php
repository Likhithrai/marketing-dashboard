<?php
/**
 * Campaign — Create
 */

require_once __DIR__ . '/../auth/guard.php';
requireLogin();

require_once __DIR__ . '/../config/database.php';

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid request.');
        redirect('campaigns/create.php');
    }

    $old = $_POST;
    $name       = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $status     = sanitize($_POST['status'] ?? 'draft');
    $channel    = sanitize($_POST['channel'] ?? '');
    $budget     = $_POST['budget'] ?? '';
    $startDate  = sanitize($_POST['start_date'] ?? '');
    $endDate    = sanitize($_POST['end_date'] ?? '');

    // Validation
    if (empty($name)) $errors[] = 'Campaign name is required.';
    if (empty($channel)) $errors[] = 'Channel is required.';
    if (!in_array($status, CAMPAIGN_STATUSES)) $errors[] = 'Invalid status.';
    if (!in_array($channel, MARKETING_CHANNELS) && !empty($channel)) $errors[] = 'Invalid channel.';
    if (!isPositiveNumber($budget)) $errors[] = 'Budget must be a positive number.';
    if (empty($startDate) || !isValidDate($startDate)) $errors[] = 'Valid start date is required.';
    if (!empty($endDate) && !isValidDate($endDate)) $errors[] = 'Invalid end date format.';
    if (!empty($endDate) && !empty($startDate) && $endDate < $startDate) $errors[] = 'End date must be after start date.';

    if (empty($errors)) {
        $db = getDB();
        $stmt = $db->prepare('INSERT INTO campaigns (name, description, status, channel, budget, start_date, end_date, created_by) VALUES (:name, :desc, :status, :channel, :budget, :start_date, :end_date, :created_by)');
        $stmt->execute([
            ':name'       => $name,
            ':desc'       => $description,
            ':status'     => $status,
            ':channel'    => $channel,
            ':budget'     => (float)$budget,
            ':start_date' => $startDate,
            ':end_date'   => !empty($endDate) ? $endDate : null,
            ':created_by' => $_SESSION['user_id']
        ]);
        setFlash('success', 'Campaign created successfully.');
        redirect('campaigns/');
    }
}

$pageTitle = 'Create Campaign';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-plus-circle me-2"></i>Create Campaign</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('dashboard.php') ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url('campaigns/') ?>">Campaigns</a></li>
                <li class="breadcrumb-item active">Create</li>
            </ol>
        </nav>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">Campaign Details</div>
    <div class="card-body">
        <form method="POST">
            <?= csrfField() ?>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Campaign Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required value="<?= e($old['name'] ?? '') ?>" placeholder="e.g. Summer Sale 2025">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <?php foreach (CAMPAIGN_STATUSES as $s): ?>
                            <option value="<?= e($s) ?>" <?= ($old['status'] ?? 'draft') === $s ? 'selected' : '' ?>><?= ucfirst(e($s)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Channel <span class="text-danger">*</span></label>
                    <select name="channel" class="form-select" required>
                        <option value="">Select Channel</option>
                        <?php foreach (MARKETING_CHANNELS as $ch): ?>
                            <option value="<?= e($ch) ?>" <?= ($old['channel'] ?? '') === $ch ? 'selected' : '' ?>><?= e($ch) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Budget ($)</label>
                    <input type="number" name="budget" class="form-control" step="0.01" min="0" value="<?= e($old['budget'] ?? '0') ?>">
                </div>
                <div class="col-md-4">
                    <!-- spacer -->
                </div>
                <div class="col-md-4">
                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" required value="<?= e($old['start_date'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="<?= e($old['end_date'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Campaign description..."><?= e($old['description'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Create Campaign</button>
                    <a href="<?= url('campaigns/') ?>" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
