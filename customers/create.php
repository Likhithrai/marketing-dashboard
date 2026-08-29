<?php
/**
 * Customer/Lead — Create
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
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) { setFlash('danger', 'Invalid request.'); redirect('customers/create.php'); }

    $old = $_POST;
    $name       = sanitize($_POST['name'] ?? '');
    $email      = sanitize($_POST['email'] ?? '');
    $company    = sanitize($_POST['company'] ?? '');
    $industry   = sanitize($_POST['industry'] ?? '');
    $location   = sanitize($_POST['location'] ?? '');
    $leadSource = sanitize($_POST['lead_source'] ?? '');
    $leadStatus = sanitize($_POST['lead_status'] ?? 'new');
    $campaignId = !empty($_POST['campaign_id']) ? (int)$_POST['campaign_id'] : null;

    if (empty($name)) $errors[] = 'Name is required.';
    if (empty($email)) $errors[] = 'Email is required.';
    if (!empty($email) && !isValidEmail($email)) $errors[] = 'Invalid email format.';
    if (!in_array($leadSource, LEAD_SOURCES)) $errors[] = 'Invalid lead source.';
    if (!in_array($leadStatus, LEAD_STATUSES)) $errors[] = 'Invalid lead status.';
    if ($campaignId !== null) {
        $campaignStmt = $db->prepare('SELECT id FROM campaigns WHERE id = :id');
        $campaignStmt->execute([':id' => $campaignId]);
        if (!$campaignStmt->fetch()) $errors[] = 'Selected campaign does not exist.';
    }

    // Duplicate email check
    if (!empty($email)) {
        $dupStmt = $db->prepare('SELECT id FROM customers WHERE email = :email');
        $dupStmt->execute([':email' => $email]);
        if ($dupStmt->fetch()) $errors[] = 'A customer with this email already exists.';
    }

    if (empty($errors)) {
        $stmt = $db->prepare('INSERT INTO customers (name, email, company, industry, location, lead_source, lead_status, campaign_id) VALUES (:name,:email,:company,:industry,:location,:source,:status,:campaign_id)');
        $stmt->execute([
            ':name' => $name, ':email' => $email, ':company' => $company ?: null,
            ':industry' => $industry ?: null, ':location' => $location ?: null,
            ':source' => $leadSource, ':status' => $leadStatus,
            ':campaign_id' => $campaignId
        ]);
        setFlash('success', 'Lead added successfully.');
        redirect('customers/');
    }
}

$pageTitle = 'Add Lead';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-person-plus me-2"></i>Add Lead</h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url('dashboard.php') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= url('customers/') ?>">Customers</a></li>
            <li class="breadcrumb-item active">Add</li>
        </ol></nav>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">Lead Details</div>
    <div class="card-body">
        <form method="POST">
            <?= csrfField() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required value="<?= e($old['name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required value="<?= e($old['email'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Company</label>
                    <input type="text" name="company" class="form-control" value="<?= e($old['company'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Industry</label>
                    <input type="text" name="industry" class="form-control" value="<?= e($old['industry'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" value="<?= e($old['location'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Lead Source <span class="text-danger">*</span></label>
                    <select name="lead_source" class="form-select" required>
                        <?php foreach (LEAD_SOURCES as $ls): ?>
                            <option value="<?= e($ls) ?>" <?= ($old['lead_source'] ?? '') === $ls ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',e($ls))) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Lead Status</label>
                    <select name="lead_status" class="form-select">
                        <?php foreach (LEAD_STATUSES as $st): ?>
                            <option value="<?= e($st) ?>" <?= ($old['lead_status'] ?? 'new') === $st ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',e($st))) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Associated Campaign</label>
                    <select name="campaign_id" class="form-select">
                        <option value="">None</option>
                        <?php foreach ($campaignsList as $camp): ?>
                            <option value="<?= $camp['id'] ?>" <?= ($old['campaign_id'] ?? '') == $camp['id'] ? 'selected' : '' ?>><?= e($camp['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Add Lead</button>
                    <a href="<?= url('customers/') ?>" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
