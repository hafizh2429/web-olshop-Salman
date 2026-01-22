<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/db.php';

if (!is_logged_in()) {
    header('Location: /login');
    exit;
}

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle remove from cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_from_cart'])) {
    $product_id = $_POST['product_id'];
    unset($_SESSION['cart'][$product_id]);
    header('Location: /cart');
    exit;
}

// Handle update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    if ($quantity > 0) {
        $_SESSION['cart'][$product_id] = $quantity;
    } else {
        unset($_SESSION['cart'][$product_id]);
    }
    header('Location: /cart');
    exit;
}


$cart_items = [];
$subtotal = 0;
if (!empty($_SESSION['cart'])) {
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
}

include __DIR__ . '/../components/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Shopping Cart</h1>

    <?php if (empty($cart_items)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <table class="w-full border-collapse">
            <thead>
                <tr>
                    <th class="border p-2">Product</th>
                    <th class="border p-2">Price</th>
                    <th class="border p-2">Quantity</th>
                    <th class="border p-2">Total</th>
                    <th class="border p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td class="border p-2"><?= e($item['product']['title']) ?></td>
                        <td class="border p-2">Rp<?= number_format($item['product']['price'], 2, ',', '.') ?></td>
                        <td class="border p-2">
                            <form method="POST">
                                <input type="hidden" name="update_quantity" value="1">
                                <input type="hidden" name="product_id" value="<?= $item['product']['id'] ?>">
                                <input type="number" name="quantity" value="<?= $item['quantity'] ?>" class="w-16 p-1 border rounded">
                                <button type="submit" class="text-blue-600 hover:underline">Update</button>
                            </form>
                        </td>
                        <td class="border p-2">Rp<?= number_format($item['product']['price'] * $item['quantity'], 2, ',', '.') ?></td>
                        <td class="border p-2">
                            <form method="POST">
                                <input type="hidden" name="remove_from_cart" value="1">
                                <input type="hidden" name="product_id" value="<?= $item['product']['id'] ?>">
                                <button type="submit" class="text-red-600 hover:underline">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="mt-8 text-right">
            <h2 class="text-xl font-semibold">Subtotal: Rp<?= number_format($subtotal, 2, ',', '.') ?></h2>
            <a href="/checkout" class="mt-4 inline-block px-6 py-3 rounded-lg bg-emerald-600 text-white font-semibold hover:bg-emerald-700">Checkout</a>
        </div>
    <?php endif; ?>
</div>


<?php include __DIR__ . '/../components/footer.php'; ?>
