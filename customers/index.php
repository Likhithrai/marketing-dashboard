<?php
/**
 * Customer/Lead Management — List Page
 */

require_once __DIR__ . '/../auth/guard.php';
requireLogin();

require_once __DIR__ . '/../config/database.php';

$db = getDB();

$search = sanitize($_GET['search'] ?? '');
$statusFilter = sanitize($_GET['lead_status'] ?? '');
$sourceFilter = sanitize($_GET['lead_source'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));

$where = [];
$params = [];

if (!empty($search)) {
    $where[] = '(cu.name LIKE :s1 OR cu.email LIKE :s2 OR cu.company LIKE :s3)';
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
}
if (!empty($statusFilter)) {
    $where[] = 'cu.lead_status = :status';
    $params[':status'] = $statusFilter;
}
if (!empty($sourceFilter)) {
    $where[] = 'cu.lead_source = :source';
    $params[':source'] = $sourceFilter;
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $db->prepare("SELECT COUNT(*) FROM customers cu {$whereClause}");
$countStmt->execute($params);
$totalRecords = $countStmt->fetchColumn();
$pagination = paginate($totalRecords, $page);

$sql = "SELECT cu.*, c.name as campaign_name FROM customers cu LEFT JOIN campaigns c ON cu.campaign_id = c.id {$whereClause} ORDER BY cu.created_at DESC LIMIT :limit OFFSET :offset";
$stmt = $db->prepare($sql);
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue(':limit', $pagination['per_page'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
$stmt->execute();
$customers = $stmt->fetchAll();

$pageTitle = 'Customers & Leads';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-people me-2"></i>Customers & Leads</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('dashboard.php') ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Customers & Leads</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="<?= url('customers/create.php') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Lead</a>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Name, email, company..." value="<?= e($search) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Lead Status</label>
            <select name="lead_status" class="form-select">
                <option value="">All Statuses</option>
                <?php foreach (LEAD_STATUSES as $s): ?>
                    <option value="<?= e($s) ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',e($s))) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Lead Source</label>
            <select name="lead_source" class="form-select">
                <option value="">All Sources</option>
                <?php foreach (LEAD_SOURCES as $ls): ?>
                    <option value="<?= e($ls) ?>" <?= $sourceFilter === $ls ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',e($ls))) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Filter</button>
        </div>
    </form>
</div>

<div class="table-container">
    <?php if (empty($customers)): ?>
        <div class="empty-state"><i class="bi bi-people"></i><h5>No leads found</h5></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Name</th><th>Email</th><th>Company</th><th>Location</th><th>Source</th><th>Status</th><th>Campaign</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($customers as $cu): ?>
                        <tr>
                            <td><a href="<?= url('customers/view.php?id=' . $cu['id']) ?>" class="fw-semibold"><?= e($cu['name']) ?></a></td>
                            <td><?= e($cu['email']) ?></td>
                            <td><?= e($cu['company'] ?? '—') ?></td>
                            <td><?= e($cu['location'] ?? '—') ?></td>
                            <td><?= ucfirst(str_replace('_',' ',e($cu['lead_source']))) ?></td>
                            <td><?= getLeadStatusBadge($cu['lead_status']) ?></td>
                            <td><?= $cu['campaign_name'] ? '<a href="'.url('campaigns/view.php?id='.$cu['campaign_id']).'">'.e($cu['campaign_name']).'</a>' : '<span class="text-muted">—</span>' ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="<?= url('customers/view.php?id=' . $cu['id']) ?>" class="btn btn-outline-primary btn-action"><i class="bi bi-eye"></i></a>
                                    <a href="<?= url('customers/edit.php?id=' . $cu['id']) ?>" class="btn btn-outline-secondary btn-action"><i class="bi bi-pencil"></i></a>
                                    <?php if (isAdmin()): ?><a href="<?= url('customers/delete.php?id=' . $cu['id'] . '&csrf_token=' . generateCSRFToken()) ?>" class="btn btn-outline-danger btn-action" data-confirm="Delete this lead?"><i class="bi bi-trash"></i></a><?php endif; ?>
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
                            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&lead_status=<?= urlencode($statusFilter) ?>&lead_source=<?= urlencode($sourceFilter) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
