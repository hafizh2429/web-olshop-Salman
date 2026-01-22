<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/helpers.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (register($name, $email, $password)) {
            header('Location: /login?registered=true');
            exit;
        } else {
            $error = "Registration failed.";
        }
    } else {
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (login($email, $password)) {
            if (is_admin()) {
                header('Location: /admin');
            } else {
                header('Location: /');
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}

include __DIR__ . '/../components/header.php';
require_once __DIR__ . '/../components/ui/button.php';
?>

<div class="min-h-screen bg-gradient-to-b from-emerald-50/40 to-white flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white border border-gray-200 rounded-2xl p-6 shadow-soft">
        <h1 class="text-2xl font-bold text-center"><?= isset($_GET['action']) && $_GET['action'] === 'register' ? "Daftar Akun GreenFood" : "Masuk ke GreenFood" ?></h1>
        
        <?php if (isset($_GET['registered'])): ?>
            <div class="mt-4 text-green-600">Registration successful! Please log in.</div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="mt-4 text-red-600"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="mt-6 space-y-4">
            <?php if (isset($_GET['action']) && $_GET['action'] === 'register'): ?>
                <input type="hidden" name="register" value="1">
                <div>
                    <label class="block text-sm text-gray-700">Nama</label>
                    <input name="name" class="mt-1 w-full h-11 px-3 border border-gray-200 rounded-lg shadow-soft placeholder:text-gray-400 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 focus:outline-none" placeholder="Nama lengkap" required>
                </div>
            <?php endif; ?>
            <div>
                <label class="block text-sm text-gray-700">Email</label>
                <input type="email" name="email" class="mt-1 w-full h-11 px-3 border border-gray-200 rounded-lg shadow-soft placeholder:text-gray-400 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 focus:outline-none" placeholder="nama@email.com" required>
            </div>
            <div>
                <label class="block text-sm text-gray-700">Password</label>
                <input type="password" name="password" class="mt-1 w-full h-11 px-3 border border-gray-200 rounded-lg shadow-soft placeholder:text-gray-400 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 focus:outline-none" placeholder="••••••••" required>
            </div>
            <?= ui_button_submit(isset($_GET['action']) && $_GET['action'] === 'register' ? "Daftar" : "Masuk", 'primary', 'w-full') ?>
        </form>
        <div class="mt-4 text-sm text-center">
            <?php if (isset($_GET['action']) && $_GET['action'] === 'register'): ?>
                <a href="/login" class="text-emerald-700 hover:underline">Sudah punya akun? Masuk</a>
            <?php else: ?>
                <a href="/login?action=register" class="text-emerald-700 hover:underline">Belum punya akun? Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>
