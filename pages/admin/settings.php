<?php
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helpers.php';

// Handle settings updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    if (isset($_FILES['qris_image'])) {
        $image_path = handle_upload($_FILES['qris_image']);
        if ($image_path) {
            $stmt = $conn->prepare("INSERT INTO settings (`key`, `value`) VALUES ('qris_image', ?) ON DUPLICATE KEY UPDATE `value` = ?");
            $stmt->bind_param("ss", $image_path, $image_path);
            $stmt->execute();
        }
    }
}

// Fetch settings
$settings_result = $conn->query("SELECT * FROM settings");
$settings_data = $settings_result->fetch_all(MYSQLI_ASSOC);
$settings = [];
foreach ($settings_data as $row) {
    $settings[$row['key']] = $row['value'];
}
?>

<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Settings</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <form method="POST" enctype="multipart/form-data" class="form-horizontal form-label-left">
                    <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">QRIS Image</label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="file" name="qris_image" class="form-control">
                            <?php if (isset($settings['qris_image'])): ?>
                                <img src="<?= e($settings['qris_image']) ?>" class="w-32 h-32 object-cover mt-2">
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="ln_solid"></div>
                    <div class="form-group">
                        <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                            <button type="submit" class="btn btn-success">Save Settings</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
