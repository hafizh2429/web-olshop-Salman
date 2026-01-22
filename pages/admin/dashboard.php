<?php
require_once __DIR__ . '/../../src/db.php';

$today_start = date('Y-m-d 00:00:00');
$today_end = date('Y-m-d 23:59:59');

$summary_stmt = $conn->prepare("SELECT COUNT(*) AS total_orders, COALESCE(SUM(total),0) AS revenue FROM orders WHERE created_at BETWEEN ? AND ?");
$summary_stmt->bind_param("ss", $today_start, $today_end);
$summary_stmt->execute();
$summary = $summary_stmt->get_result()->fetch_assoc();

$pending_stmt = $conn->prepare("SELECT COUNT(*) AS pending_orders FROM orders WHERE status = 'pending'");
$pending_stmt->execute();
$pending = $pending_stmt->get_result()->fetch_assoc();

$since = date('Y-m-d 00:00:00', strtotime('-30 days'));
$top_stmt = $conn->prepare("SELECT oi.title AS product_title, COALESCE(SUM(oi.quantity),0) AS units_sold FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE o.created_at >= ? GROUP BY oi.title ORDER BY units_sold DESC LIMIT 1");
$top_stmt->bind_param("s", $since);
$top_stmt->execute();
$top = $top_stmt->get_result()->fetch_assoc();
?>

<div class="row">
  <div class="col-md-3">
    <div class="x_panel">
      <div class="x_title"><h2>Order Hari Ini</h2><div class="clearfix"></div></div>
      <div class="x_content"><h3><?= (int)$summary['total_orders'] ?></h3></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="x_panel">
      <div class="x_title"><h2>Pendapatan Hari Ini</h2><div class="clearfix"></div></div>
      <div class="x_content"><h3>Rp<?= number_format($summary['revenue'], 2, ',', '.') ?></h3></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="x_panel">
      <div class="x_title"><h2>Order Pending</h2><div class="clearfix"></div></div>
      <div class="x_content"><h3><?= (int)$pending['pending_orders'] ?></h3></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="x_panel">
      <div class="x_title"><h2>Produk Terlaris (30 hari)</h2><div class="clearfix"></div></div>
      <div class="x_content">
        <div><?= isset($top['product_title']) ? htmlspecialchars($top['product_title'], ENT_QUOTES, 'UTF-8') : '-' ?></div>
        <small>Terjual: <?= isset($top['units_sold']) ? (int)$top['units_sold'] : 0 ?></small>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Selamat datang</h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p>Gunakan menu di kiri untuk mengelola produk, kategori, pesanan, pengguna, dan laporan.</p>
      </div>
    </div>
  </div>
</div>
