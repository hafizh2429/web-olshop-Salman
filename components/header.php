<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenFood</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              sans: ['Inter','ui-sans-serif','system-ui','-apple-system','Segoe UI','Roboto','Helvetica Neue','Arial','Noto Sans','sans-serif']
            },
            boxShadow: {
              soft: '0 1px 2px rgba(16,24,40,.05), 0 1px 3px rgba(16,24,40,.1)'
            }
          }
        }
      }
    </script>
    <style>html{scroll-behavior:smooth}</style>
    </head>
<body class="font-sans antialiased text-gray-900">
    <header class="bg-white/90 backdrop-blur border-b">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-[160px_1fr_auto] items-center gap-3 px-4 py-2.5">
            <a href="/" class="text-xl font-extrabold text-emerald-600">GreenFood</a>

            <form action="/" method="GET" class="flex items-center">
                <div class="relative flex-1">
                    <input
                        type="text"
                        name="q"
                        placeholder="Cari produk segar, promo, dll"
                        class="w-full h-10 px-4 pr-12 rounded-full border border-gray-200 shadow-soft placeholder:text-gray-400 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 focus:outline-none text-sm"
                        value="<?= e($_GET['q'] ?? '') ?>"
                    />
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">⌕</span>
                </div>
                <button type="submit" class="ml-3 h-10 px-4 rounded-full bg-emerald-600 text-white font-semibold hover:bg-emerald-700 text-sm">Cari</button>
            </form>

            <nav class="flex items-center justify-end space-x-3">
                <?php $cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
                <button id="openCartBtn" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full border border-gray-300 text-gray-800 hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4m12-4l-2 4M7 21a1 1 0 100-2 1 1 0 000 2zm10 0a1 1 0 100-2 1 1 0 000 2z" />
                    </svg>
                    <?php if ($cart_count > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-emerald-600 text-white text-[10px] rounded-full px-1.5 py-0.5 leading-none">
                            <?= (int)$cart_count ?>
                        </span>
                    <?php endif; ?>
                </button>
                <?php if (is_logged_in()): ?>
                    <a href="/account/profile" class="px-4 h-10 inline-flex items-center rounded-full border border-gray-300 text-gray-800 hover:bg-gray-50 text-sm">Profil</a>
                    <a href="/logout" class="px-4 h-10 inline-flex items-center rounded-full border border-gray-300 text-gray-800 hover:bg-gray-50 text-sm">Logout</a>
                <?php else: ?>
                    <a href="/login" class="inline-flex items-center gap-2 px-4 h-10 rounded-full border border-gray-300 text-gray-800 hover:bg-gray-50 text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6l-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2h3l2-2m4-5h8m-4-4l4 4-4 4" />
                        </svg>
                        Login
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <div id="cartOverlay" class="fixed inset-0 bg-black/30 hidden"></div>
    <aside id="cartSidebar" class="fixed right-0 top-0 h-full w-full max-w-sm bg-white border-l shadow-soft transform translate-x-full transition-transform">
        <div class="p-4 border-b flex items-center justify-between">
            <div class="font-semibold">Keranjang</div>
            <button id="closeCartBtn" class="w-8 h-8 rounded-full border border-gray-300">✕</button>
        </div>
        <div class="p-4 overflow-y-auto h-[calc(100%-56px)]">
            <?php if (!is_logged_in()): ?>
                <p class="text-gray-600 text-sm">Silakan login untuk melihat keranjang.</p>
                <a href="/login" class="mt-3 inline-block px-4 py-2 rounded-full bg-emerald-600 text-white text-sm">Login</a>
            <?php else: ?>
                <?php
                $cart_items = [];
                $subtotal = 0;
                if (!empty($_SESSION['cart'])) {
                    require_once __DIR__ . '/../src/db.php';
                    $product_ids = array_keys($_SESSION['cart']);
                    $ids_string = implode(',', array_map('intval', $product_ids));
                    if ($ids_string !== '') {
                        $stmt = $conn->prepare("SELECT id,title,price,image FROM products WHERE id IN ($ids_string)");
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $products = $result->fetch_all(MYSQLI_ASSOC);
                        foreach ($products as $product) {
                            $qty = $_SESSION['cart'][$product['id']];
                            $cart_items[] = ['product' => $product, 'quantity' => $qty];
                            $subtotal += $product['price'] * $qty;
                        }
                    }
                }
                ?>
                <?php if (empty($cart_items)): ?>
                    <p class="text-gray-600 text-sm">Keranjang kosong</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="flex gap-3 items-center border border-gray-200 rounded-lg p-2">
                                <img src="<?= e(image_url($item['product']['image']) ?: '/public/admin_template/images/media.jpg') ?>" alt="<?= e($item['product']['title']) ?>" class="w-12 h-12 object-cover rounded">
                                <div class="flex-1">
                                    <div class="font-semibold text-sm text-gray-900"><?= e($item['product']['title']) ?></div>
                                    <div class="text-xs text-gray-600">Qty: <?= (int)$item['quantity'] ?></div>
                                    <div class="text-sm text-gray-900">Rp<?= number_format($item['product']['price'] * $item['quantity'], 2, ',', '.') ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-4 border-t border-gray-200 pt-4">
                        <div class="flex justify-between text-sm"><span>Subtotal</span><span>Rp<?= number_format($subtotal, 2, ',', '.') ?></span></div>
                        <div class="mt-3 flex gap-2">
                            <a href="/cart" class="px-4 py-2 rounded-full border border-gray-300 text-sm">Lihat Keranjang</a>
                            <a href="/checkout" class="px-4 py-2 rounded-full bg-emerald-600 text-white text-sm">Checkout</a>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </aside>
    <script>
      (function(){
        var openBtn=document.getElementById('openCartBtn');
        var closeBtn=document.getElementById('closeCartBtn');
        var overlay=document.getElementById('cartOverlay');
        var sidebar=document.getElementById('cartSidebar');
        function open(){overlay.classList.remove('hidden');sidebar.classList.remove('translate-x-full');}
        function close(){overlay.classList.add('hidden');sidebar.classList.add('translate-x-full');}
        if(openBtn)openBtn.addEventListener('click',open);
        if(closeBtn)closeBtn.addEventListener('click',close);
        if(overlay)overlay.addEventListener('click',close);
        document.addEventListener('keydown',function(e){if(e.key==='Escape')close();});
      })();
    </script>
