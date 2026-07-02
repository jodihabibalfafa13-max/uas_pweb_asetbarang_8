<?php
/**
 * File: export_pdf.php
 * Fungsi: Meng-generate laporan data aset dalam format PDF
 * menggunakan library mandiri MiniPDF (tanpa dependency composer/internet).
 */
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/AsetController.php';
require_once __DIR__ . '/vendor/fpdf/MiniPDF.php';

AuthController::requireLogin();

$asetController = new AsetController();
$kondisi = $_GET['kondisi'] ?? '';
$dari    = $_GET['dari'] ?? '';
$sampai  = $_GET['sampai'] ?? '';
$data    = $asetController->getForReport($kondisi, $dari, $sampai);

$pdf = new MiniPDF('L'); // Landscape agar kolom muat
$pdf->addPage();

$w = $pdf->getPageWidth();
$h = $pdf->getPageHeight();
$top = $h - 40;

// ---- Header laporan ----
$pdf->text(40, $top, 15, 'LAPORAN DATA ASET BARANG', true);
$pdf->text(40, $top - 16, 10, 'SIMASET - Sistem Manajemen Aset Barang | NIM 251011700378');
$filterInfo = 'Filter: Kondisi=' . ($kondisi ?: 'Semua') . '  Periode=' . ($dari ?: '-') . ' s/d ' . ($sampai ?: '-');
$pdf->text(40, $top - 30, 9, $filterInfo);
$pdf->line(40, $top - 38, $w - 40, $top - 38);

// ---- Header kolom tabel ----
$cols = [
    ['label' => 'ID',       'x' => 40,  'w' => 90],
    ['label' => 'Kode',     'x' => 130, 'w' => 70],
    ['label' => 'Nama Aset','x' => 200, 'w' => 160],
    ['label' => 'Kategori', 'x' => 360, 'w' => 100],
    ['label' => 'Lokasi',   'x' => 460, 'w' => 100],
    ['label' => 'Jml',      'x' => 560, 'w' => 40],
    ['label' => 'Kondisi',  'x' => 600, 'w' => 90],
    ['label' => 'Tgl',      'x' => 690, 'w' => 70],
];

$y = $top - 55;
foreach ($cols as $c) {
    $pdf->text($c['x'], $y, 9, $c['label'], true);
}
$pdf->line(40, $y - 5, $w - 40, $y - 5);
$y -= 20;

// ---- Isi tabel ----
foreach ($data as $row) {
    if ($y < 50) { // pindah halaman jika sudah mepet
        $pdf->addPage();
        $y = $h - 40;
    }
    $pdf->text(40,  $y, 8, substr($row['id'], 0, 16));
    $pdf->text(130, $y, 8, $row['kode_aset']);
    $pdf->text(200, $y, 8, substr($row['nama_aset'], 0, 26));
    $pdf->text(360, $y, 8, substr($row['kategori'], 0, 16));
    $pdf->text(460, $y, 8, substr($row['lokasi'], 0, 16));
    $pdf->text(560, $y, 8, (string)$row['jumlah']);
    $pdf->text(600, $y, 8, $row['kondisi']);
    $pdf->text(690, $y, 8, $row['tanggal_perolehan']);
    $y -= 16;
}

$pdf->text(40, 30, 8, 'Dicetak pada: ' . date('d-m-Y H:i'));

$pdf->output('laporan_aset_barang.pdf', 'D');
