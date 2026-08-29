<?php
require_once __DIR__ . '/../auth/guard.php'; requireRole(ROLE_ADMIN); require_once __DIR__ . '/../config/database.php';
$id=(int)($_GET['id']??0); if($id<=0||!validateCSRFToken($_GET['csrf_token']??'')){setFlash('danger','Invalid request.');redirect('performance/');}
$db=getDB();$stmt=$db->prepare('DELETE FROM campaign_performance WHERE id=?');$stmt->execute([$id]);setFlash($stmt->rowCount()?'success':'warning',$stmt->rowCount()?'Performance record deleted.':'Performance record not found.');redirect('performance/');
