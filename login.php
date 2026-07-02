<?php
/**
 * File: login.php
 * Fungsi: Halaman & proses Login. Bagian 'controller' dipanggil di sini
 * karena project menggunakan pola front-controller sederhana per halaman.
 */
session_start();
require_once __DIR__ . '/controller/AuthController.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$auth = new AuthController();
$message = null;
$messageType = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $auth->handleLogin($_POST);
    if ($result['success']) {
        header('Location: dashboard.php');
        exit;
    } else {
        $message = $result['message'];
    }
}

// Pesan sukses dari halaman registrasi (dikirim lewat query string)
if (isset($_GET['registered'])) {
    $message = 'Registrasi berhasil! Silakan login menggunakan akun Anda.';
    $messageType = 'success';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SIMASET</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        <span class="tag-label">ASET-8 &middot; UAS PW2</span>
        <h1>Masuk ke SIMASET</h1>
        <p class="sub">Sistem Manajemen Aset Barang</p>

        <?php if ($message): ?>
            <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>

        <p style="text-align:center; margin-top:16px; font-size:13.5px;">
            Belum punya akun? <a href="register.php">Registrasi di sini</a>
        </p>
    </div>
</div>
</body>
</html>
