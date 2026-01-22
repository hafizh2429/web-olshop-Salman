<?php
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';

$start = isset($_GET['start']) ? $_GET['start'] : date('Y-m-01');
$end = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d');
$start_dt = date('Y-m-d 00:00:00', strtotime($start));
$end_dt = date('Y-m-d 23:59:59', strtotime($end));

$sum_stmt = $conn->prepare("SELECT COUNT(*) AS total_orders, COALESCE(SUM(total),0) AS total_revenue, COALESCE(AVG(total),0) AS avg_order_value FROM orders WHERE created_at BETWEEN ? AND ?");
$sum_stmt->bind_param("ss", $start_dt, $end_dt);
$sum_stmt->execute();
$sum = $sum_stmt->get_result()->fetch_assoc();

$status_stmt = $conn->prepare("SELECT status, COUNT(*) AS cnt, COALESCE(SUM(total),0) AS revenue FROM orders WHERE created_at BETWEEN ? AND ? GROUP BY status ORDER BY revenue DESC");
$status_stmt->bind_param("ss", $start_dt, $end_dt);
$status_stmt->execute();
$status_rows = $status_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$orders_stmt = $conn->prepare("SELECT id, buyer_name, buyer_email, subtotal, discount, delivery_fee, total, status, payment_method, created_at FROM orders WHERE created_at BETWEEN ? AND ? ORDER BY created_at DESC");
$orders_stmt->bind_param("ss", $start_dt, $end_dt);
$orders_stmt->execute();
$orders = $orders_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$top_stmt = $conn->prepare("SELECT oi.title AS product_title, COALESCE(SUM(oi.quantity),0) AS units_sold, COALESCE(SUM(oi.price*oi.quantity),0) AS revenue FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE o.created_at BETWEEN ? AND ? GROUP BY oi.title ORDER BY units_sold DESC LIMIT 5");
$top_stmt->bind_param("ss", $start_dt, $end_dt);
$top_stmt->execute();
$top_products = $top_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Laporan Penjualan</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <form class="row g-2 align-items-end" method="get" action="/admin">
                    <input type="hidden" name="page" value="reports">
                    <div class="col-auto">
                        <label for="start">Tanggal mulai</label>
                        <input type="date" id="start" name="start" class="form-control" value="<?= e(date('Y-m-d', strtotime($start))) ?>">
                    </div>
                    <div class="col-auto">
                        <label for="end">Tanggal akhir</label>
                        <input type="date" id="end" name="end" class="form-control" value="<?= e(date('Y-m-d', strtotime($end))) ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-success">Terapkan</button>
                    </div>
                    <div class="col-auto">
                        <a class="btn btn-outline-secondary" href="/admin?page=reports">Reset</a>
                    </div>
                    <div class="col-auto">
                        <a class="btn btn-primary" href="/admin/reports/download?start=<?= e(date('Y-m-d', strtotime($start))) ?>&end=<?= e(date('Y-m-d', strtotime($end))) ?>">Download Laporan Pendahuluan (CSV)</a>
                    </div>
                </form>

                <div class="row" style="margin-top:16px;">
                    <div class="col-md-3">
                        <div class="x_panel">
                            <div class="x_title"><h2>Total Order</h2><div class="clearfix"></div></div>
                            <div class="x_content"><h3><?= (int)$sum['total_orders'] ?></h3></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="x_panel">
                            <div class="x_title"><h2>Total Pendapatan</h2><div class="clearfix"></div></div>
                            <div class="x_content"><h3>Rp<?= number_format($sum['total_revenue'], 2, ',', '.') ?></h3></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="x_panel">
                            <div class="x_title"><h2>Rata-rata Order</h2><div class="clearfix"></div></div>
                            <div class="x_content"><h3>Rp<?= number_format($sum['avg_order_value'], 2, ',', '.') ?></h3></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="x_panel">
                            <div class="x_title"><h2>Status Teratas</h2><div class="clearfix"></div></div>
                            <div class="x_content">
                                <?php if (count($status_rows)): ?>
                                    <div><?= e($status_rows[0]['status']) ?> (<?= (int)$status_rows[0]['cnt'] ?>)</div>
                                <?php else: ?>
                                    <div>-</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="x_panel">
                            <div class="x_title"><h2>Ringkasan Status</h2><div class="clearfix"></div></div>
                            <div class="x_content">
                                <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Status</th>
                                            <th>Jumlah</th>
                                            <th>Pendapatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($status_rows as $row): ?>
                                            <tr>
                                                <td><?= e($row['status']) ?></td>
                                                <td><?= (int)$row['cnt'] ?></td>
                                                <td>Rp<?= number_format($row['revenue'], 2, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="x_panel">
                            <div class="x_title"><h2>Top Produk</h2><div class="clearfix"></div></div>
                            <div class="x_content">
                                <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Terjual</th>
                                            <th>Pendapatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($top_products as $p): ?>
                                            <tr>
                                                <td><?= e($p['product_title']) ?></td>
                                                <td><?= (int)$p['units_sold'] ?></td>
                                                <td>Rp<?= number_format($p['revenue'], 2, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="x_panel">
                    <div class="x_title"><h2>Detail Order</h2><div class="clearfix"></div></div>
                    <div class="x_content">
                        <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Pembeli</th>
                                    <th>Email</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Metode Bayar</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $o): ?>
                                    <tr>
                                        <td><?= $o['id'] ?></td>
                                        <td><?= e($o['buyer_name']) ?></td>
                                        <td><?= e($o['buyer_email']) ?></td>
                                        <td>Rp<?= number_format($o['total'], 2, ',', '.') ?></td>
                                        <td><?= e($o['status']) ?></td>
                                        <td><?= e($o['payment_method']) ?></td>
                                        <td><?= $o['created_at'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
