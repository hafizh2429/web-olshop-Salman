<?php
require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/auth.php';

function ui_product_card(array $product)
{
    ob_start();
    ?>
    <div class="bg-white border border-gray-200 rounded-2xl p-3 shadow-soft">
        <img src="<?= e(image_url($product['image']) ?: '/public/admin_template/images/media.jpg') ?>" alt="<?= e($product['title']) ?>" class="w-full h-28 object-cover rounded-lg mb-3">
        <h3 class="font-semibold text-base"><?= e($product['title']) ?></h3>
        <p class="text-gray-600 text-sm">Rp<?= number_format($product['price'], 2, ',', '.') ?></p>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
            <input type="hidden" name="add_to_cart" value="1">
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <button type="submit" class="mt-3 w-full h-10 px-4 rounded-full bg-emerald-600 text-white font-semibold hover:bg-emerald-700 text-sm">Tambah ke Keranjang</button>
        </form>
    </div>
    <?php
    return ob_get_clean();
}
