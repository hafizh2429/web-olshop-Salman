<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/db.php';
if (!is_logged_in()) { header('Location: /login'); exit; }
$user = current_user();
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($order_id <= 0) {
    $stmt = $conn->prepare("SELECT id FROM orders WHERE buyer_email = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("s", $user['email']);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $order_id = $res ? (int)$res['id'] : 0;
}
$order = null;
if ($order_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND buyer_email = ?");
    $stmt->bind_param("is", $order_id, $user['email']);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
}
if (!$order) { header('Location: /'); exit; }
$items_stmt = $conn->prepare("SELECT title, price, quantity, image FROM order_items WHERE order_id = ?");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items = $items_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
include __DIR__ . '/../components/header.php';
?>

<div class="min-h-screen bg-gradient-to-b from-emerald-50/40 to-white">
  <section class="max-w-3xl mx-auto px-4 py-10">
    <div class="bg-white border border-gray-200 rounded-2xl shadow-soft">
      <div class="p-6 border-b border-gray-200 flex items-center justify-between">
        <div>
          <div class="text-sm text-gray-600">Faktur Pembayaran</div>
          <div class="text-xl font-bold">#<?= (int)$order['id'] ?></div>
          <div class="text-sm text-gray-600"><?= e(date('d M Y H:i', strtotime($order['created_at']))) ?></div>
        </div>
        <div class="text-right">
          <div class="text-sm"><span class="px-2 py-1 rounded-full border border-gray-300"><?= e($order['status']) ?></span></div>
          <div class="mt-2 text-sm text-gray-600">Metode: <?= e($order['payment_method']) ?></div>
        </div>
      </div>
      <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <div class="text-sm text-gray-600">Pembeli</div>
          <div class="font-semibold text-gray-900"><?= e($order['buyer_name']) ?></div>
          <div class="text-sm text-gray-700"><?= e($order['buyer_email']) ?></div>
        </div>
        <div>
          <div class="text-sm text-gray-600">Alamat Pengiriman</div>
          <div class="text-sm text-gray-700 whitespace-pre-line"><?= e($order['buyer_address']) ?></div>
        </div>
      </div>
      <div class="px-6">
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead>
              <tr class="text-left text-gray-600">
                <th class="py-3">Produk</th>
                <th class="py-3">Qty</th>
                <th class="py-3">Harga</th>
                <th class="py-3">Total</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $it): ?>
                <tr class="border-t">
                  <td class="py-3">
                    <div class="flex items-center gap-3">
                      <img src="<?= e(image_url($it['image']) ?: '/public/admin_template/images/media.jpg') ?>" alt="<?= e($it['title']) ?>" class="w-12 h-12 rounded object-cover">
                      <div class="font-medium text-gray-900"><?= e($it['title']) ?></div>
                    </div>
                  </td>
                  <td class="py-3"><?= (int)$it['quantity'] ?></td>
                  <td class="py-3">Rp<?= number_format($it['price'], 2, ',', '.') ?></td>
                  <td class="py-3">Rp<?= number_format($it['price'] * $it['quantity'], 2, ',', '.') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="p-6 border-t border-gray-200">
        <div class="space-y-2 text-sm">
          <div class="flex justify-between"><span>Subtotal</span><span>Rp<?= number_format($order['subtotal'], 2, ',', '.') ?></span></div>
          <div class="flex justify-between"><span>Diskon</span><span>- Rp<?= number_format($order['discount'], 2, ',', '.') ?></span></div>
          <div class="flex justify-between"><span>Biaya Pengiriman</span><span>Rp<?= number_format($order['delivery_fee'], 2, ',', '.') ?></span></div>
          <div class="flex justify-between font-semibold text-gray-900"><span>Total</span><span>Rp<?= number_format($order['total'], 2, ',', '.') ?></span></div>
        </div>
        <div class="mt-6 flex gap-3">
          <button onclick="window.print()" class="px-4 py-2 rounded-full border border-gray-300">Cetak</button>
          <a href="/account/orders" class="px-4 py-2 rounded-full border border-gray-300">Order Saya</a>
          <a href="/" class="px-4 py-2 rounded-full bg-emerald-600 text-white">Belanja Lagi</a>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
