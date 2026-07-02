<?php
/**
 * File: index.php
 * Fungsi: Titik masuk utama aplikasi. Mengarahkan ke dashboard jika sudah
 * login, atau ke halaman login jika belum.
 */
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
