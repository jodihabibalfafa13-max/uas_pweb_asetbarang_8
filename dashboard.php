<?php
/**
 * File: dashboard.php
 * Fungsi: Halaman ringkasan (dashboard) setelah login, menampilkan
 * statistik singkat data aset.
 */
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/AsetController.php';

AuthController::requireLogin();

$asetController = new AsetController();
$semuaAset = $asetController->getAll();
$total = count($semuaAset);

$baik = count(array_filter($semuaAset, fn($a) => $a['kondisi'] === 'Baik'));
$rusakRingan = count(array_filter($semuaAset, fn($a) => $a['kondisi'] === 'Rusak Ringan'));
$rusakBerat = count(array_filter($semuaAset, fn($a) => $a['kondisi'] === 'Rusak Berat'));

$activeMenu = 'dashboard';
$pageTitle = 'Dashboard';
require __DIR__ . '/view/dashboard.php';
