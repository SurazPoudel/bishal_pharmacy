<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
ensure_session();
require_admin();

$rows = $pdo->query("SELECT o.order_id, o.created_at, o.status, o.payment_method, o.total_amount,
                            u.full_name, u.email
                     FROM orders o JOIN users u ON u.user_id = o.user_id
                     ORDER BY o.created_at DESC")->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="lifecare_sales.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['order_id','date','status','payment_method','total_amount','customer_name','customer_email']);
foreach ($rows as $r) {
    fputcsv($out, [
        $r['order_id'],
        $r['created_at'],
        $r['status'],
        $r['payment_method'],
        $r['total_amount'],
        $r['full_name'],
        $r['email'],
    ]);
}
fclose($out);
exit;
