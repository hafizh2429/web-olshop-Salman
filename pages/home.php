<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../components/ui/product-card.php';

// Fetch products and categories
$products_result = $conn->query("SELECT * FROM products");
$products = $products_result->fetch_all(MYSQLI_ASSOC);

$categories_result = $conn->query("SELECT * FROM categories");
$categories = $categories_result->fetch_all(MYSQLI_ASSOC);

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }
    if (!is_logged_in()) {
        header('Location: /login');
        exit;
    }
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $product_id = (int)$_POST['product_id'];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    header('Location: /');
    exit;
}

include __DIR__ . '/../components/header.php';
?>

<div class="min-h-screen bg-gradient-to-b from-emerald-50/40 to-white">
    <section class="max-w-7xl mx-auto px-4 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <div>
                <p class="inline-flex items-center gap-2 text-xs md:text-sm text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-full border border-emerald-200">Promo Spesial Minggu Ini</p>
                <h1 class="mt-3 text-4xl md:text-5xl font-extrabold tracking-tight leading-tight text-gray-900">Belanja kebutuhan harian lebih cepat dan hemat</h1>
                <p class="mt-3 text-gray-600 text-sm md:text-base">Pilih dari ribuan produk segar, kebutuhan rumah tangga, dan cemilan favorit dengan harga terbaik.</p>
                <div class="mt-6 flex gap-3">
                    <a href="#products" class="h-10 px-5 rounded-full bg-emerald-600 text-white font-semibold inline-flex items-center justify-center hover:bg-emerald-700 text-sm">Mulai Belanja</a>
                    <a href="#categories" class="h-10 px-5 rounded-full bg-white border border-gray-200 font-semibold inline-flex items-center justify-center hover:border-emerald-200 text-sm">Lihat Kategori</a>
                </div>
                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-3">
                    <!-- Gratis Ongkir -->
                    <div class="flex items-center gap-3 bg-white border border-emerald-100 rounded-2xl p-3 shadow-soft">
                        <span class="inline-flex items-center justify-center w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h9v10H3zM12 11h5l4 4v2h-9v-6zM7 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </span>
                        <div>
                            <div class="font-semibold text-base text-gray-900">Gratis Ongkir</div>
                            <div class="text-xs text-gray-500">>100rb</div>
                        </div>
                    </div>

                    <!-- Jaminan Segar -->
                    <div class="flex items-center gap-3 bg-white border border-emerald-100 rounded-2xl p-3 shadow-soft">
                        <span class="inline-flex items-center justify-center w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2l7 4v6c0 5-3.5 9-7 10-3.5-1-7-5-7-10V6l7-4zM9 12l2 2 4-4" />
                            </svg>
                        </span>
                        <div>
                            <div class="font-semibold text-base text-gray-900">Jaminan Segar</div>
                            <div class="text-xs text-gray-500">100%</div>
                        </div>
                    </div>

                    <!-- Cepat Sampai -->
                    <div class="flex items-center gap-3 bg-white border border-emerald-100 rounded-2xl p-3 shadow-soft">
                        <span class="inline-flex items-center justify-center w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10h8M13 14h6M3 12h6l-2 3m2-3l-2-3" />
                            </svg>
                        </span>
                        <div>
                            <div class="font-semibold text-base text-gray-900">Cepat Sampai</div>
                            <div class="text-xs text-gray-500">< 2 jam</div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <img class="w-full rounded-2xl border border-gray-200 shadow-soft" src="/asset/buah.png" alt="Produk Segar" />
            </div>
        </div>
    </section>

    <!-- Kategori & filter -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <section id="categories" class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Kategori</h2>
            <div class="flex gap-3 overflow-x-auto pb-2">
                <button class="px-4 py-2 rounded-xl border whitespace-nowrap bg-emerald-600 text-white border-emerald-600">Semua</button>
                <?php foreach ($categories as $category): ?>
                    <button class="px-4 py-2 rounded-xl border whitespace-nowrap bg-white border-gray-200 hover:border-emerald-200">
                        <?= e($category['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="text-sm text-gray-700">Urutkan</label>
                    <select class="mt-1 w-full border border-gray-200 rounded-lg p-2"><option>Paling relevan</option></select>
                </div>
                <div>
                    <label class="text-sm text-gray-700">Min Harga</label>
                    <input type="number" class="mt-1 w-full border border-gray-200 rounded-lg p-2" placeholder="0">
                </div>
                <div>
                    <label class="text-sm text-gray-700">Max Harga</label>
                    <input type="number" class="mt-1 w-full border border-gray-200 rounded-lg p-2">
                </div>
                <div>
                    <label class="text-sm text-gray-700">Tampilan</label>
                    <select class="mt-1 w-full border border-gray-200 rounded-lg p-2"><option>Grid</option><option>List</option></select>
                </div>
            </div>
        </section>

        <section id="products">
            <?php if (empty($products)): ?>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 text-center text-gray-600">Tidak ada produk yang cocok dengan filter saat ini.</div>
            <?php else: ?>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <?php foreach ($products as $product): ?>
                        <?= ui_product_card($product) ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Ringkasan belanja -->
        <section class="mt-8 rounded-2xl border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold mb-2">Ringkasan Belanja</h3>
            <?php if (empty($_SESSION['cart'])): ?>
                <p class="text-gray-600">Keranjang kosong</p>
            <?php else: ?>
                <p class="text-gray-600">Item: <?= count($_SESSION['cart']) ?></p>
                <a href="/cart" class="mt-2 inline-block px-4 py-2 rounded-lg bg-emerald-600 text-white">Lihat Keranjang</a>
            <?php endif; ?>
        </section>
    </main>

    <footer class="mt-16 border-t border-gray-200 py-8 text-center text-sm text-gray-500">
        © <?= date('Y') ?> GreenFood. All rights reserved.
    </footer>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
