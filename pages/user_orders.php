<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/db.php';

if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

$user = current_user();
$orders_result = $conn->prepare("SELECT * FROM orders WHERE buyer_email = ? ORDER BY created_at DESC");
$orders_result->bind_param("s", $user['email']);
$orders_result->execute();
$orders = $orders_result->get_result()->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/../components/user_dashboard_header.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Orders</h1>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= $order['id'] ?></td>
                <td>Rp<?= number_format($order['total'], 2, ',', '.') ?></td>
                <td><?= e($order['status']) ?></td>
                <td><?= $order['created_at'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../components/user_dashboard_footer.php'; ?>
