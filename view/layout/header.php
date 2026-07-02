<?php
/**
 * File: view/layout/header.php
 * Fungsi: Layout bersama (sidebar + topbar) untuk semua halaman setelah login.
 * Variabel $activeMenu dan $pageTitle diisi oleh file pemanggil.
 */
$activeMenu = $activeMenu ?? '';
$pageTitle  = $pageTitle ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?> - SIMASET</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <span class="tag-label">ASET-8</span>
            <h1>SIMASET</h1>
            <small>Sistem Manajemen Aset Barang</small>
        </div>
        <nav>
            <a href="dashboard.php" class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
            <a href="aset.php" class="<?= $activeMenu === 'aset' ? 'active' : '' ?>">Data Aset</a>
            <a href="aset_form.php" class="<?= $activeMenu === 'tambah' ? 'active' : '' ?>">Tambah Aset</a>
            <a href="laporan.php" class="<?= $activeMenu === 'laporan' ? 'active' : '' ?>">Laporan</a>
            <a href="logout.php">Logout</a>
        </nav>
        <div class="user-box">
            Masuk sebagai<br>
            <strong style="color:#F3F4F6"><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? '') ?></strong>
        </div>
    </aside>
    <main class="main">
