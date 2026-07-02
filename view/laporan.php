<?php require __DIR__ . '/layout/header.php'; ?>

<div class="topbar">
    <div>
        <div class="pagetitle-eyebrow">Rekap Data</div>
        <h2>Laporan Data Aset</h2>
        <p><?= count($dataLaporan) ?> data sesuai filter</p>
    </div>
    <div style="display:flex; gap:8px;">
        <a class="btn btn-secondary" target="_blank"
           href="export_pdf.php?kondisi=<?= urlencode($kondisi) ?>&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>">
           Export PDF
        </a>
        <a class="btn btn-primary"
           href="export_excel.php?kondisi=<?= urlencode($kondisi) ?>&dari=<?= urlencode($dari) ?>&sampai=<?= urlencode($sampai) ?>">
           Export Excel
        </a>
    </div>
</div>

<div class="card">
    <form method="GET" action="laporan.php" style="margin-bottom:18px;">
        <div class="form-row" style="grid-template-columns: 1fr 1fr 1fr auto;">
            <div>
                <label for="kondisi">Kondisi</label>
                <select id="kondisi" name="kondisi">
                    <option value="">Semua Kondisi</option>
                    <?php foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $opt): ?>
                        <option value="<?= $opt ?>" <?= $kondisi === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="dari">Dari Tanggal</label>
                <input type="date" id="dari" name="dari" value="<?= htmlspecialchars($dari) ?>">
            </div>
            <div>
                <label for="sampai">Sampai Tanggal</label>
                <input type="date" id="sampai" name="sampai" value="<?= htmlspecialchars($sampai) ?>">
            </div>
            <div>
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-outline">Filter</button>
            </div>
        </div>
    </form>

    <table>
        <thead>
        <tr>
            <th>ID</th><th>Kode</th><th>Nama Aset</th><th>Kategori</th><th>Lokasi</th>
            <th>Jumlah</th><th>Kondisi</th><th>Tgl Perolehan</th><th>Nilai (Rp)</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($dataLaporan as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['id']) ?></td>
                <td><span class="kode-aset"><?= htmlspecialchars($a['kode_aset']) ?></span></td>
                <td><?= htmlspecialchars($a['nama_aset']) ?></td>
                <td><?= htmlspecialchars($a['kategori']) ?></td>
                <td><?= htmlspecialchars($a['lokasi']) ?></td>
                <td><?= (int)$a['jumlah'] ?></td>
                <td><?= htmlspecialchars($a['kondisi']) ?></td>
                <td><?= htmlspecialchars($a['tanggal_perolehan']) ?></td>
                <td><?= number_format((float)$a['nilai_aset'], 0, ',', '.') ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($dataLaporan)): ?>
            <tr><td colspan="9" style="text-align:center; color:#9CA3AF;">Tidak ada data untuk filter ini.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>
