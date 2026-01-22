<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/db.php';

if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

if (empty($_SESSION['cart'])) {
    header('Location: /cart');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $user = current_user();
    $subtotal = 0;
    $cart_items = [];
    $product_ids = array_keys($_SESSION['cart']);
    $ids_string = implode(',', array_map('intval', $product_ids));
    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($ids_string)");
    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);

    foreach ($products as $product) {
        $quantity = $_SESSION['cart'][$product['id']];
        $cart_items[] = [
            'product' => $product,
            'quantity' => $quantity,
        ];
        $subtotal += $product['price'] * $quantity;
    }

    // For simplicity, we'll use hardcoded fees and no discount
    $delivery_fee = 15000;
    $discount = 0.00;
    $total = $subtotal + $delivery_fee - $discount;

    $conn->begin_transaction();

    try {
        // Include discount column to satisfy NOT NULL constraint in schema
        $order_stmt = $conn->prepare("INSERT INTO orders (buyer_name, buyer_email, buyer_address, subtotal, discount, delivery_fee, total, status, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', 'cod')");
        // Types: name(s), email(s), address(s), subtotal(d), discount(d), delivery_fee(d), total(d)
        $order_stmt->bind_param("sssdddd", $user['name'], $user['email'], $_POST['address'], $subtotal, $discount, $delivery_fee, $total);
        $order_stmt->execute();
        $order_id = $conn->insert_id;

        $items_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, title, price, quantity, image) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($cart_items as $item) {
            $items_stmt->bind_param("iisdis", $order_id, $item['product']['id'], $item['product']['title'], $item['product']['price'], $item['quantity'], $item['product']['image']);
            $items_stmt->execute();
        }

        $conn->commit();
        $_SESSION['cart'] = [];
        header('Location: /order_success?id=' . $order_id);
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        die("Order placement failed.");
    }
}

include __DIR__ . '/../components/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Checkout</h1>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
        <div>
            <label class="block text-sm text-gray-700">Address</label>
            <textarea name="address" class="mt-1 w-full px-3 py-2 border border-gray-200 rounded-lg" required></textarea>
        </div>
        <button type="submit" class="mt-4 px-6 py-3 rounded-lg bg-emerald-600 text-white font-semibold hover:bg-emerald-700">Place Order</button>
    </form>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
