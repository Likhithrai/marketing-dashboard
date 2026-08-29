<?php
require_once __DIR__ . '/../auth/guard.php'; requireLogin(); require_once __DIR__ . '/../config/database.php';
if (!file_exists(__DIR__ . '/../vendor/autoload.php')) { http_response_code(503); exit('Excel export needs PhpSpreadsheet. Run composer install.'); }
require_once __DIR__ . '/../vendor/autoload.php';
$type=$_GET['type']??'campaigns'; if(!in_array($type,['campaigns','customers','performance'],true)){http_response_code(400);exit('Invalid export type.');}
$db=getDB(); $queries=['campaigns'=>'SELECT id,name,description,status,channel,budget,start_date,end_date,created_at FROM campaigns ORDER BY id','customers'=>'SELECT id,name,email,company,industry,location,lead_source,lead_status,campaign_id,created_at FROM customers ORDER BY id','performance'=>'SELECT id,campaign_id,record_date,impressions,clicks,leads,conversions,revenue,cost FROM campaign_performance ORDER BY record_date'];
$rows=$db->query($queries[$type])->fetchAll(PDO::FETCH_ASSOC); $sheet=(new \PhpOffice\PhpSpreadsheet\Spreadsheet())->getActiveSheet();
if($rows){$sheet->fromArray(array_keys($rows[0]),null,'A1');$sheet->fromArray($rows,null,'A2');} else {$sheet->setCellValue('A1','No data');}
$sheet->setTitle(ucfirst($type)); foreach(range('A',$sheet->getHighestColumn()) as $col)$sheet->getColumnDimension($col)->setAutoSize(true);
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');header('Content-Disposition: attachment; filename="'.$type.'-'.date('Y-m-d').'.xlsx"');(new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($sheet->getParent()))->save('php://output'); exit;
