<?php
// A simple router.

$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);

$static_file = __DIR__ . '/../' . ltrim($path, '/');
if ($path !== '/' && is_file($static_file)) {
    return false;
}

$routes = [
    '/' => 'pages/home.php',
    '/login' => 'pages/login.php',
    '/logout' => 'pages/logout.php',
    '/admin' => 'pages/admin.php',
    '/cart' => 'pages/cart.php',
    '/profile' => 'pages/profile.php',
    '/checkout' => 'pages/checkout.php',
    '/order_success' => 'pages/order_success.php',
    '/account/profile' => 'pages/profile.php',
    '/account/orders' => 'pages/user_orders.php',
    '/account/address' => 'pages/user_address.php',
    '/account/change-password' => 'pages/user_change_password.php',
    '/admin/reports/download' => 'src/reports_download.php',
];

if (array_key_exists($path, $routes)) {
    require_once __DIR__ . '/../' . $routes[$path];
} else {
    http_response_code(404);
    echo "Page not found";
}
