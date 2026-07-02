<?php require __DIR__ . '/layout/header.php'; ?>

<div class="topbar">
    <div>
        <div class="pagetitle-eyebrow"><?= $isEdit ? 'Ubah Data' : 'Data Baru' ?></div>
        <h2><?= $isEdit ? 'Edit Aset' : 'Tambah Aset Baru' ?></h2>
        <p>Lengkapi form di bawah ini dengan benar. Semua field wajib diisi.</p>
    </div>
    <a href="aset.php" class="btn btn-outline">&larr; Kembali</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <strong>Periksa kembali input Anda:</strong>
        <ul>
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card" style="max-width:720px;">
    <form method="POST" action="aset_form.php<?= $isEdit ? '?id=' . urlencode($data['id']) : '' ?>" enctype="multipart/form-data">
        <input type="hidden" name="is_edit" value="<?= $isEdit ? '1' : '0' ?>">
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id'] ?? '') ?>">

        <?php if ($isEdit): ?>
            <label>ID Data</label>
            <input type="text" value="<?= htmlspecialchars($data['id']) ?>" disabled>
        <?php endif; ?>

        <div class="form-row">
            <div>
                <label for="kode_aset">Kode Aset</label>
                <input type="text" id="kode_aset" name="kode_aset" required
                       placeholder="Contoh: AST-001"
                       value="<?= htmlspecialchars($data['kode_aset'] ?? '') ?>">
            </div>
            <div>
                <label for="nama_aset">Nama Aset</label>
                <input type="text" id="nama_aset" name="nama_aset" required
                       placeholder="Contoh: Laptop Lenovo Thinkpad"
                       value="<?= htmlspecialchars($data['nama_aset'] ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="kategori">Kategori</label>
                <input type="text" id="kategori" name="kategori" required
                       placeholder="Contoh: Elektronik, Furnitur, dll"
                       value="<?= htmlspecialchars($data['kategori'] ?? '') ?>">
            </div>
            <div>
                <label for="lokasi">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi" required
                       placeholder="Contoh: Ruang Server Lt.2"
                       value="<?= htmlspecialchars($data['lokasi'] ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="kondisi">Kondisi</label>
                <select id="kondisi" name="kondisi" required>
                    <?php foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $opt): ?>
                        <option value="<?= $opt ?>" <?= (($data['kondisi'] ?? '') === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="jumlah">Jumlah</label>
                <input type="number" id="jumlah" name="jumlah" min="1" required
                       value="<?= htmlspecialchars($data['jumlah'] ?? '1') ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="tanggal_perolehan">Tanggal Perolehan</label>
                <input type="date" id="tanggal_perolehan" name="tanggal_perolehan" required
                       value="<?= htmlspecialchars($data['tanggal_perolehan'] ?? '') ?>">
            </div>
            <div>
                <label for="nilai_aset">Nilai Aset (Rp)</label>
                <input type="number" id="nilai_aset" name="nilai_aset" min="0" step="0.01" required
                       value="<?= htmlspecialchars($data['nilai_aset'] ?? '') ?>">
            </div>
        </div>

        <label for="foto">Foto Aset <?= $isEdit ? '(kosongkan jika tidak ingin mengganti)' : '(jpg/jpeg/png, maks 2MB)' ?></label>
        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png">
        <?php if ($isEdit && !empty($data['foto'])): ?>
            <div style="margin:-6px 0 14px;">
                <img class="thumb" src="uploads/<?= htmlspecialchars($data['foto']) ?>" alt="foto saat ini">
                <small style="color:var(--clr-ink-soft)"> Foto saat ini</small>
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary btn-block"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
    </form>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>
