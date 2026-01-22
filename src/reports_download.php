<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';
if (!is_admin()) {
    http_response_code(403);
    exit;
}
require_once __DIR__ . '/db.php';

$start = isset($_GET['start']) ? $_GET['start'] : date('Y-m-01');
$end = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d');
$start_dt = date('Y-m-d 00:00:00', strtotime($start));
$end_dt = date('Y-m-d 23:59:59', strtotime($end));

$sum_stmt = $conn->prepare("SELECT COUNT(*) AS total_orders, COALESCE(SUM(total),0) AS total_revenue, COALESCE(AVG(total),0) AS avg_order_value FROM orders WHERE created_at BETWEEN ? AND ?");
$sum_stmt->bind_param("ss", $start_dt, $end_dt);
$sum_stmt->execute();
$sum = $sum_stmt->get_result()->fetch_assoc();

$orders_stmt = $conn->prepare("SELECT id, buyer_name, buyer_email, subtotal, discount, delivery_fee, total, status, payment_method, created_at FROM orders WHERE created_at BETWEEN ? AND ? ORDER BY created_at DESC");
$orders_stmt->bind_param("ss", $start_dt, $end_dt);
$orders_stmt->execute();
$orders = $orders_stmt->get_result();

$filename = 'laporan_pendahuluan_' . date('Y-m-d', strtotime($start)) . '_to_' . date('Y-m-d', strtotime($end)) . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$out = fopen('php://output', 'w');
fputcsv($out, ['Periode', date('Y-m-d', strtotime($start)), date('Y-m-d', strtotime($end))]);
fputcsv($out, ['Total Order', (int)$sum['total_orders']]);
fputcsv($out, ['Total Pendapatan', number_format($sum['total_revenue'], 2, '.', '')]);
fputcsv($out, ['Rata-rata Order', number_format($sum['avg_order_value'], 2, '.', '')]);
fputcsv($out, []);
fputcsv($out, ['Order ID','Buyer Name','Buyer Email','Subtotal','Discount','Delivery Fee','Total','Status','Payment Method','Created At']);
while ($row = $orders->fetch_assoc()) {
    fputcsv($out, [
        $row['id'],
        $row['buyer_name'],
        $row['buyer_email'],
        number_format($row['subtotal'], 2, '.', ''),
        number_format($row['discount'], 2, '.', ''),
        number_format($row['delivery_fee'], 2, '.', ''),
        number_format($row['total'], 2, '.', ''),
        $row['status'],
        $row['payment_method'],
        $row['created_at'],
    ]);
}
fclose($out);
exit;

