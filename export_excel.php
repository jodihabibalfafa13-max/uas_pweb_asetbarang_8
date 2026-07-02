<?php
/**
 * File: export_excel.php
 * Fungsi: Meng-generate laporan data aset dalam format Excel (.xls).
 * Menggunakan teknik table HTML dengan header Content-Type Excel,
 * sehingga tidak memerlukan library composer/PhpSpreadsheet eksternal
 * dan tetap bisa dibuka secara native oleh Microsoft Excel.
 */
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/AsetController.php';

AuthController::requireLogin();

$asetController = new AsetController();
$kondisi = $_GET['kondisi'] ?? '';
$dari    = $_GET['dari'] ?? '';
$sampai  = $_GET['sampai'] ?? '';
$data    = $asetController->getForReport($kondisi, $dari, $sampai);

header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="laporan_aset_barang.xls"');
echo "\xEF\xBB\xBF"; // BOM agar karakter UTF-8 terbaca benar oleh Excel
?>
<table border="1">
    <tr>
        <th colspan="9" style="font-size:14px;">LAPORAN DATA ASET BARANG - SIMASET (NIM 251011700378)</th>
    </tr>
    <tr>
        <th>ID</th>
        <th>Kode Aset</th>
        <th>Nama Aset</th>
        <th>Kategori</th>
        <th>Lokasi</th>
        <th>Jumlah</th>
        <th>Kondisi</th>
        <th>Tanggal Perolehan</th>
        <th>Nilai Aset (Rp)</th>
    </tr>
    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['kode_aset']) ?></td>
        <td><?= htmlspecialchars($row['nama_aset']) ?></td>
        <td><?= htmlspecialchars($row['kategori']) ?></td>
        <td><?= htmlspecialchars($row['lokasi']) ?></td>
        <td><?= (int)$row['jumlah'] ?></td>
        <td><?= htmlspecialchars($row['kondisi']) ?></td>
        <td><?= htmlspecialchars($row['tanggal_perolehan']) ?></td>
        <td><?= (float)$row['nilai_aset'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
