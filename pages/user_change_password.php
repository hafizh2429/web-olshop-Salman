<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/helpers.php';

if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

include __DIR__ . '/../components/user_dashboard_header.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Change Password</h1>
</div>

<p>This page is under construction.</p>

<?php include __DIR__ . '/../components/user_dashboard_footer.php'; ?>
