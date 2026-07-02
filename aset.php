<?php
/**
 * File: aset.php
 * Fungsi: Menampilkan daftar seluruh data aset (READ) dan menyediakan
 * fitur pencarian (Searching) berdasarkan kata kunci.
 */
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/AsetController.php';

AuthController::requireLogin();

$asetController = new AsetController();
$keyword = trim($_GET['q'] ?? '');
$dataAset = $asetController->getAll($keyword);

$activeMenu = 'aset';
$pageTitle = 'Data Aset';
require __DIR__ . '/view/aset_list.php';
