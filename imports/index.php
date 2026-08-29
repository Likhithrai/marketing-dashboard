<?php
require_once __DIR__ . '/../auth/guard.php'; requireLogin();
require_once __DIR__ . '/../config/database.php';
$summary = null; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) { setFlash('danger','Invalid request.'); redirect('imports/'); }
    $type = $_POST['type'] ?? ''; $file = $_FILES['spreadsheet'] ?? null;
    if (!in_array($type, ['campaigns','customers','performance'], true) || !$file || $file['error'] !== UPLOAD_ERR_OK) $error='Choose a valid data type and .xlsx file.';
    elseif (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'xlsx') $error='Only .xlsx workbooks are accepted.';
    elseif (!file_exists(__DIR__ . '/../vendor/autoload.php')) $error='PhpSpreadsheet is not installed. Run composer install from the project folder first.';
    else {
        require_once __DIR__ . '/../vendor/autoload.php';
        try {
            $rows = \PhpOffice\PhpSpreadsheet\IOFactory::load($file['tmp_name'])->getActiveSheet()->toArray(null, true, true, false);
            $headers = array_map(fn($v)=>strtolower(trim((string)$v)), array_shift($rows) ?: []);
            $required = ['campaigns'=>['name','channel','status','budget','start_date'], 'customers'=>['name','email','lead_source','lead_status'], 'performance'=>['campaign_id','record_date','impressions','clicks','leads','conversions','revenue','cost']][$type];
            $missing = array_diff($required, $headers); if ($missing) throw new RuntimeException('Missing required columns: '.implode(', ', $missing));
            $db=getDB(); $success=0; $failed=[];
            foreach ($rows as $n=>$row) { if (!array_filter($row, fn($v)=>$v !== null && $v !== '')) continue; $r=array_combine($headers, array_pad($row,count($headers),null));
                try {
                    if ($type==='campaigns') { if (!$r['name'] || !$r['channel'] || !in_array(strtolower($r['status']),CAMPAIGN_STATUSES,true) || !isPositiveNumber($r['budget']) || !isValidDate($r['start_date'])) throw new RuntimeException('invalid campaign fields');
                        $q=$db->prepare('SELECT id FROM campaigns WHERE name=?'); $q->execute([trim($r['name'])]); if($q->fetch()) throw new RuntimeException('duplicate campaign name');
                        $db->prepare('INSERT INTO campaigns(name,description,status,channel,budget,start_date,end_date,created_by) VALUES(?,?,?,?,?,?,?,?)')->execute([trim($r['name']),$r['description']??null,strtolower($r['status']),trim($r['channel']),(float)$r['budget'],$r['start_date'],($r['end_date'] ?? '') ?: null,$_SESSION['user_id']]);
                    } elseif ($type==='customers') { if(!$r['name'] || !isValidEmail($r['email']) || !in_array(strtolower($r['lead_source']),LEAD_SOURCES,true) || !in_array(strtolower($r['lead_status']),LEAD_STATUSES,true)) throw new RuntimeException('invalid customer fields');
                        $q=$db->prepare('SELECT id FROM customers WHERE email=?');$q->execute([trim($r['email'])]);if($q->fetch()) throw new RuntimeException('duplicate email');
                        $cid=($r['campaign_id']??'')!==''?(int)$r['campaign_id']:null; if($cid){$q=$db->prepare('SELECT id FROM campaigns WHERE id=?');$q->execute([$cid]);if(!$q->fetch())throw new RuntimeException('campaign_id does not exist');}
                        $db->prepare('INSERT INTO customers(name,email,company,industry,location,lead_source,lead_status,campaign_id) VALUES(?,?,?,?,?,?,?,?)')->execute([trim($r['name']),trim($r['email']),$r['company']??null,$r['industry']??null,$r['location']??null,strtolower($r['lead_source']),strtolower($r['lead_status']),$cid]);
                    } else { foreach(['impressions','clicks','leads','conversions','revenue','cost'] as $f)if(!isPositiveNumber($r[$f]))throw new RuntimeException("invalid $f"); if(!isValidDate($r['record_date']))throw new RuntimeException('invalid record_date');
                        $q=$db->prepare('SELECT id FROM campaigns WHERE id=?');$q->execute([(int)$r['campaign_id']]);if(!$q->fetch())throw new RuntimeException('campaign_id does not exist');
                        $db->prepare('INSERT INTO campaign_performance(campaign_id,record_date,impressions,clicks,leads,conversions,revenue,cost) VALUES(?,?,?,?,?,?,?,?)')->execute([(int)$r['campaign_id'],$r['record_date'],(int)$r['impressions'],(int)$r['clicks'],(int)$r['leads'],(int)$r['conversions'],(float)$r['revenue'],(float)$r['cost']]); }
                    $success++;
                } catch (Throwable $e) { $failed[]='Row '.($n+2).': '.$e->getMessage(); }
            } $summary=['success'=>$success,'failed'=>$failed];
        } catch (Throwable $e) {$error='Import stopped: '.$e->getMessage();}
    }
}
$pageTitle='Import Data'; require_once __DIR__.'/../includes/header.php'; require_once __DIR__.'/../includes/sidebar.php'; ?>
<div class="page-header"><div><h1><i class="bi bi-cloud-upload me-2"></i>Import Data</h1><p class="text-muted mb-0">Upload validated Excel data to campaigns, customers, or performance.</p></div><a class="btn btn-outline-primary" href="<?=url('api/export.php')?>"><i class="bi bi-download me-1"></i>Export data</a></div>
<?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<?php if($summary):?><div class="alert alert-success">Imported <?= $summary['success'] ?> row(s); <?=count($summary['failed'])?> row(s) rejected.</div><?php if($summary['failed']):?><div class="alert alert-warning"><strong>Rejected rows</strong><ul class="mb-0"><?php foreach($summary['failed'] as $m):?><li><?=e($m)?></li><?php endforeach;?></ul></div><?php endif;?><?php endif;?>
<div class="card"><div class="card-body"><form method="post" enctype="multipart/form-data" class="row g-3"><?=csrfField()?><div class="col-md-4"><label class="form-label">Data type</label><select class="form-select" name="type"><option value="campaigns">Campaigns</option><option value="customers">Customers / Leads</option><option value="performance">Performance</option></select></div><div class="col-md-8"><label class="form-label">Excel workbook (.xlsx)</label><input class="form-control" type="file" name="spreadsheet" accept=".xlsx" required></div><div class="col-12"><button class="btn btn-primary">Validate & Import</button></div></form></div><div class="card-footer text-muted small">Headers: campaigns: name, channel, status, budget, start_date; customers: name, email, lead_source, lead_status; performance: campaign_id, record_date, impressions, clicks, leads, conversions, revenue, cost. Optional columns match the database field names.</div></div>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
