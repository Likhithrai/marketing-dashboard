<?php
/**
 * Customer/Lead — View Detail
 */

require_once __DIR__ . '/../auth/guard.php';
requireLogin();
require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { setFlash('danger', 'Invalid customer.'); redirect('customers/'); }

$db = getDB();
$stmt = $db->prepare('SELECT cu.*, c.name as campaign_name FROM customers cu LEFT JOIN campaigns c ON cu.campaign_id = c.id WHERE cu.id = :id');
$stmt->execute([':id' => $id]);
$customer = $stmt->fetch();
if (!$customer) { setFlash('danger', 'Customer not found.'); redirect('customers/'); }

$pageTitle = $customer['name'];
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="page-header">
    <div>
        <h1><?= e($customer['name']) ?></h1>
        <nav aria-label="breadcrumb"><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url('dashboard.php') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= url('customers/') ?>">Customers</a></li>
            <li class="breadcrumb-item active"><?= e($customer['name']) ?></li>
        </ol></nav>
    </div>
    <a href="<?= url('customers/edit.php?id=' . $id) ?>" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Contact Information</div>
            <div class="card-body">
                <table class="table table-borderless mb-0" style="font-size:0.85rem;">
                    <tr><td class="text-muted" style="width:35%;">Name</td><td><?= e($customer['name']) ?></td></tr>
                    <tr><td class="text-muted">Email</td><td><a href="mailto:<?= e($customer['email']) ?>"><?= e($customer['email']) ?></a></td></tr>
                    <tr><td class="text-muted">Company</td><td><?= e($customer['company'] ?? '—') ?></td></tr>
                    <tr><td class="text-muted">Industry</td><td><?= e($customer['industry'] ?? '—') ?></td></tr>
                    <tr><td class="text-muted">Location</td><td><?= e($customer['location'] ?? '—') ?></td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Lead Information</div>
            <div class="card-body">
                <table class="table table-borderless mb-0" style="font-size:0.85rem;">
                    <tr><td class="text-muted" style="width:35%;">Source</td><td><?= ucfirst(str_replace('_',' ',e($customer['lead_source']))) ?></td></tr>
                    <tr><td class="text-muted">Status</td><td><?= getLeadStatusBadge($customer['lead_status']) ?></td></tr>
                    <tr><td class="text-muted">Campaign</td><td><?= $customer['campaign_name'] ? '<a href="'.url('campaigns/view.php?id='.$customer['campaign_id']).'">'.e($customer['campaign_name']).'</a>' : '<span class="text-muted">—</span>' ?></td></tr>
                    <tr><td class="text-muted">Created</td><td><?= formatDate($customer['created_at'], 'M d, Y H:i') ?></td></tr>
                    <tr><td class="text-muted">Updated</td><td><?= formatDate($customer['updated_at'] ?? '', 'M d, Y H:i') ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
