<?php
/**
 * File: register.php
 * Fungsi: Halaman & proses Registrasi akun baru.
 */
session_start();
require_once __DIR__ . '/controller/AuthController.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$auth = new AuthController();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $auth->handleRegister($_POST);
    if ($result['success']) {
        header('Location: login.php?registered=1');
        exit;
    } else {
        $errors = $result['errors'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi - SIMASET</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card" style="width:420px;">
        <span class="tag-label">ASET-8 &middot; UAS PW2</span>
        <h1>Buat Akun Baru</h1>
        <p class="sub">Daftar untuk mengakses SIMASET</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <strong>Registrasi gagal:</strong>
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required
                   value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>">

            <label for="username">Username</label>
            <input type="text" id="username" name="username" required
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <label for="konfirmasi_password">Konfirmasi Password</label>
            <input type="password" id="konfirmasi_password" name="konfirmasi_password" required>

            <button type="submit" class="btn btn-primary btn-block">Daftar</button>
        </form>

        <p style="text-align:center; margin-top:16px; font-size:13.5px;">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>
    </div>
</div>
</body>
</html>
