<?php
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';

// Handle topup actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }
    $id = $_POST['id'];
    if ($_POST['action'] === 'approve') {
        // This should be a transaction
        $conn->begin_transaction();
        $topup_stmt = $conn->prepare("SELECT user_id, amount FROM wallet_topups WHERE id = ?");
        $topup_stmt->bind_param("i", $id);
        $topup_stmt->execute();
        $topup_result = $topup_stmt->get_result();
        $topup = $topup_result->fetch_assoc();

        if ($topup) {
            $update_wallet_stmt = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?");
            $update_wallet_stmt->bind_param("di", $topup['amount'], $topup['user_id']);
            $update_wallet_stmt->execute();

            $update_topup_stmt = $conn->prepare("UPDATE wallet_topups SET status = 'approved' WHERE id = ?");
            $update_topup_stmt->bind_param("i", $id);
            $update_topup_stmt->execute();
            $conn->commit();
        } else {
            $conn->rollback();
        }
    } elseif ($_POST['action'] === 'reject') {
        $stmt = $conn->prepare("UPDATE wallet_topups SET status = 'rejected' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

// Fetch topup requests
$topups_result = $conn->query("SELECT w.*, u.email FROM wallet_topups w JOIN users u ON w.user_id = u.id ORDER BY w.created_at DESC");
$topups = $topups_result->fetch_all(MYSQLI_ASSOC);
?>

<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Topup Approvals</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Amount</th>
                            <th>Proof</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topups as $topup): ?>
                            <tr>
                                <td><?= e($topup['email']) ?></td>
                                <td>Rp<?= number_format($topup['amount'], 2, ',', '.') ?></td>
                                <td>
                                    <?php if ($topup['proof']): ?>
                                        <a href="<?= e($topup['proof']) ?>" target="_blank" class="btn btn-xs btn-info">View</a>
                                    <?php endif; ?>
                                </td>
                                <td><?= e($topup['status']) ?></td>
                                <td><?= $topup['created_at'] ?></td>
                                <td>
                                    <?php if ($topup['status'] === 'pending'): ?>
                                        <form method="POST" class="inline-block">
                                            <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
                                            <input type="hidden" name="id" value="<?= $topup['id'] ?>">
                                            <button type="submit" name="action" value="approve" class="btn btn-xs btn-success">Approve</button>
                                        </form>
                                        <form method="POST" class="inline-block">
                                            <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
                                            <input type="hidden" name="id" value="<?= $topup['id'] ?>">
                                            <button type="submit" name="action" value="reject" class="btn btn-xs btn-danger">Reject</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
