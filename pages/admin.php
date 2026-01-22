<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/helpers.php';

if (!is_admin()) {
    header('Location: /login');
    exit;
}

include __DIR__ . '/../components/admin_header.php';

$page = $_GET['page'] ?? 'dashboard';

$admin_page = __DIR__ . "/admin/{$page}.php";
if (file_exists($admin_page)) {
    include $admin_page;
} else {
    echo "Page not found.";
}

include __DIR__ . '/../components/admin_footer.php';
