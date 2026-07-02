<?php
/**
 * File: laporan.php
 * Fungsi: Halaman laporan data aset. Menyediakan filter (kondisi & rentang
 * tanggal) serta tombol export ke PDF dan Excel.
 */
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/AsetController.php';

AuthController::requireLogin();

$asetController = new AsetController();

$kondisi = $_GET['kondisi'] ?? '';
$dari    = $_GET['dari'] ?? '';
$sampai  = $_GET['sampai'] ?? '';

$dataLaporan = $asetController->getForReport($kondisi, $dari, $sampai);

$activeMenu = 'laporan';
$pageTitle = 'Laporan Data Aset';
require __DIR__ . '/view/laporan.php';
