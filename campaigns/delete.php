<?php
/**
 * Campaign — Delete
 */

require_once __DIR__ . '/../auth/guard.php';
requireRole(ROLE_ADMIN);

require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? 0);
$csrfToken = $_GET['csrf_token'] ?? '';

if ($id <= 0 || !validateCSRFToken($csrfToken)) {
    setFlash('danger', 'Invalid request.');
    redirect('campaigns/');
}

$db = getDB();

// Check campaign exists
$stmt = $db->prepare('SELECT id, name FROM campaigns WHERE id = :id');
$stmt->execute([':id' => $id]);
$campaign = $stmt->fetch();

if (!$campaign) {
    setFlash('danger', 'Campaign not found.');
    redirect('campaigns/');
}

// Delete (CASCADE will handle campaign_performance; customers will be SET NULL)
$stmt = $db->prepare('DELETE FROM campaigns WHERE id = :id');
$stmt->execute([':id' => $id]);

setFlash('success', 'Campaign "' . $campaign['name'] . '" deleted successfully.');
redirect('campaigns/');
