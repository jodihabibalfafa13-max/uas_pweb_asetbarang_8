<?php require __DIR__ . '/layout/header.php'; ?>

<div class="topbar">
    <div>
        <div class="pagetitle-eyebrow">Kelola Data</div>
        <h2>Data Aset Barang</h2>
        <p><?= count($dataAset) ?> data ditemukan<?= $keyword ? " untuk pencarian \"" . htmlspecialchars($keyword) . "\"" : '' ?></p>
    </div>
    <a href="aset_form.php" class="btn btn-primary">+ Tambah Aset</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?= $_GET['msg'] === 'deleted' ? 'Data aset berhasil dihapus.' : 'Data berhasil disimpan.' ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="toolbar">
        <form method="GET" action="aset.php" class="search-box">
            <input type="text" name="q" placeholder="Cari kode, nama, kategori, lokasi..."
                   value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn btn-outline">Cari</button>
            <?php if ($keyword): ?>
                <a href="aset.php" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <table>
        <thead>
        <tr>
            <th>Foto</th>
            <th>ID</th>
            <th>Kode</th>
            <th>Nama Aset</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Nilai (Rp)</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($dataAset as $a): ?>
            <tr>
                <td>
                    <?php if (!empty($a['foto'])): ?>
                        <img class="thumb" src="uploads/<?= htmlspecialchars($a['foto']) ?>" alt="foto">
                    <?php else: ?>
                        <div class="thumb-placeholder">&#128230;</div>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($a['id']) ?></td>
                <td><span class="kode-aset"><?= htmlspecialchars($a['kode_aset']) ?></span></td>
                <td><?= htmlspecialchars($a['nama_aset']) ?></td>
                <td><?= htmlspecialchars($a['kategori']) ?></td>
                <td><?= htmlspecialchars($a['lokasi']) ?></td>
                <td><?= (int)$a['jumlah'] ?></td>
                <td>
                    <?php
                        $badgeClass = $a['kondisi'] === 'Baik' ? 'badge-ok' : ($a['kondisi'] === 'Rusak Ringan' ? 'badge-warn' : 'badge-danger');
                    ?>
                    <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($a['kondisi']) ?></span>
                </td>
                <td><?= number_format((float)$a['nilai_aset'], 0, ',', '.') ?></td>
                <td>
                    <a class="btn btn-outline btn-sm" href="aset_form.php?id=<?= urlencode($a['id']) ?>">Edit</a>
                    <a class="btn btn-danger btn-sm" href="aset_hapus.php?id=<?= urlencode($a['id']) ?>"
                       onclick="return confirm('Yakin ingin menghapus aset ini?');">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($dataAset)): ?>
            <tr><td colspan="10" style="text-align:center; color:#9CA3AF;">Tidak ada data.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>
