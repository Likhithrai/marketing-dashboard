<?php
/**
 * Campaign Management — List Page
 * Displays campaigns with search, filter, and CRUD actions.
 */

require_once __DIR__ . '/../auth/guard.php';
requireLogin();

require_once __DIR__ . '/../config/database.php';

$db = getDB();

// Search & Filter
$search = sanitize($_GET['search'] ?? '');
$statusFilter = sanitize($_GET['status'] ?? '');
$channelFilter = sanitize($_GET['channel'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));

// Build query
$where = [];
$params = [];

if (!empty($search)) {
    $where[] = '(c.name LIKE :search OR c.description LIKE :search2)';
    $params[':search'] = "%{$search}%";
    $params[':search2'] = "%{$search}%";
}
if (!empty($statusFilter)) {
    $where[] = 'c.status = :status';
    $params[':status'] = $statusFilter;
}
if (!empty($channelFilter)) {
    $where[] = 'c.channel = :channel';
    $params[':channel'] = $channelFilter;
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Count total records
$countStmt = $db->prepare("SELECT COUNT(*) FROM campaigns c {$whereClause}");
$countStmt->execute($params);
$totalRecords = $countStmt->fetchColumn();

$pagination = paginate($totalRecords, $page);

// Fetch campaigns
$sql = "SELECT c.*, u.full_name as created_by_name 
        FROM campaigns c 
        LEFT JOIN users u ON c.created_by = u.id 
        {$whereClause} 
        ORDER BY c.created_at DESC 
        LIMIT :limit OFFSET :offset";

$stmt = $db->prepare($sql);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->bindValue(':limit', $pagination['per_page'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pagination['offset'], PDO::PARAM_INT);
$stmt->execute();
$campaigns = $stmt->fetchAll();

$pageTitle = 'Campaigns';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h1><i class="bi bi-megaphone me-2"></i>Campaign Management</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('dashboard.php') ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Campaigns</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="<?= url('campaigns/create.php') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>New Campaign
        </a>
    </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Search campaigns..." 
                   value="<?= e($search) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <?php foreach (CAMPAIGN_STATUSES as $s): ?>
                    <option value="<?= e($s) ?>" <?= $statusFilter === $s ? 'selected' : '' ?>>
                        <?= ucfirst(e($s)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Channel</label>
            <select name="channel" class="form-select">
                <option value="">All Channels</option>
                <?php foreach (MARKETING_CHANNELS as $ch): ?>
                    <option value="<?= e($ch) ?>" <?= $channelFilter === $ch ? 'selected' : '' ?>>
                        <?= e($ch) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Filter</button>
        </div>
    </form>
</div>

<!-- Campaigns Table -->
<div class="table-container">
    <?php if (empty($campaigns)): ?>
        <div class="empty-state">
            <i class="bi bi-megaphone"></i>
            <h5>No campaigns found</h5>
            <p>Try adjusting your filters or create a new campaign.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Campaign</th>
                        <th>Channel</th>
                        <th>Status</th>
                        <th>Budget</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Created By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($campaigns as $c): ?>
                        <tr>
                            <td>
                                <a href="<?= url('campaigns/view.php?id=' . $c['id']) ?>" class="fw-semibold">
                                    <?= e($c['name']) ?>
                                </a>
                            </td>
                            <td><span class="badge bg-light text-dark"><?= e($c['channel']) ?></span></td>
                            <td><?= getStatusBadge($c['status']) ?></td>
                            <td><?= formatCurrency($c['budget']) ?></td>
                            <td><?= formatDate($c['start_date']) ?></td>
                            <td><?= formatDate($c['end_date']) ?></td>
                            <td><?= e($c['created_by_name'] ?? 'N/A') ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="<?= url('campaigns/view.php?id=' . $c['id']) ?>" 
                                       class="btn btn-outline-primary btn-action" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= url('campaigns/edit.php?id=' . $c['id']) ?>" 
                                       class="btn btn-outline-secondary btn-action" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if (isAdmin()): ?>
                                    <a href="<?= url('campaigns/delete.php?id=' . $c['id'] . '&csrf_token=' . generateCSRFToken()) ?>" 
                                       class="btn btn-outline-danger btn-action" title="Delete"
                                       data-confirm="Are you sure you want to delete this campaign? This will also delete all associated performance data.">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($pagination['total_pages'] > 1): ?>
            <nav class="d-flex justify-content-between align-items-center p-3">
                <small class="text-muted">
                    Showing <?= $pagination['offset'] + 1 ?>–<?= min($pagination['offset'] + $pagination['per_page'], $totalRecords) ?> 
                    of <?= $totalRecords ?> campaigns
                </small>
                <ul class="pagination mb-0">
                    <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                        <li class="page-item <?= $i === $pagination['current'] ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($statusFilter) ?>&channel=<?= urlencode($channelFilter) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
