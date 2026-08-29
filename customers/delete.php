<?php
/**
 * Customer/Lead — Delete
 */

require_once __DIR__ . '/../auth/guard.php';
requireRole(ROLE_ADMIN);
require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? 0);
$csrfToken = $_GET['csrf_token'] ?? '';

if ($id <= 0 || !validateCSRFToken($csrfToken)) { setFlash('danger', 'Invalid request.'); redirect('customers/'); }

$db = getDB();
$stmt = $db->prepare('SELECT id, name FROM customers WHERE id = :id');
$stmt->execute([':id' => $id]);
$customer = $stmt->fetch();

if (!$customer) { setFlash('danger', 'Customer not found.'); redirect('customers/'); }

$stmt = $db->prepare('DELETE FROM customers WHERE id = :id');
$stmt->execute([':id' => $id]);

setFlash('success', 'Lead "' . $customer['name'] . '" deleted.');
redirect('customers/');
