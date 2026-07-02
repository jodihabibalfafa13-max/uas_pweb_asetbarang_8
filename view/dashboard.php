<?php require __DIR__ . '/layout/header.php'; ?>

<div class="topbar">
    <div>
        <div class="pagetitle-eyebrow">Ringkasan</div>
        <h2>Dashboard</h2>
        <p>Selamat datang kembali, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>.</p>
    </div>
    <a href="aset_form.php" class="btn btn-primary">+ Tambah Aset</a>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="num"><?= $total ?></div>
        <div class="lbl">Total Aset</div>
    </div>
    <div class="stat-card" style="border-left-color: var(--clr-ok)">
        <div class="num"><?= $baik ?></div>
        <div class="lbl">Kondisi Baik</div>
    </div>
    <div class="stat-card" style="border-left-color: var(--clr-warn)">
        <div class="num"><?= $rusakRingan ?></div>
        <div class="lbl">Rusak Ringan</div>
    </div>
    <div class="stat-card" style="border-left-color: var(--clr-danger)">
        <div class="num"><?= $rusakBerat ?></div>
        <div class="lbl">Rusak Berat</div>
    </div>
</div>

<div class="card">
    <h3 style="margin-top:0;">Aset Terbaru</h3>
    <table>
        <thead>
        <tr>
            <th>ID</th><th>Kode</th><th>Nama Aset</th><th>Lokasi</th><th>Kondisi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach (array_slice($semuaAset, 0, 5) as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['id']) ?></td>
                <td><span class="kode-aset"><?= htmlspecialchars($a['kode_aset']) ?></span></td>
                <td><?= htmlspecialchars($a['nama_aset']) ?></td>
                <td><?= htmlspecialchars($a['lokasi']) ?></td>
                <td>
                    <?php
                        $badgeClass = $a['kondisi'] === 'Baik' ? 'badge-ok' : ($a['kondisi'] === 'Rusak Ringan' ? 'badge-warn' : 'badge-danger');
                    ?>
                    <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($a['kondisi']) ?></span>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if ($total === 0): ?>
            <tr><td colspan="5" style="text-align:center; color:#9CA3AF;">Belum ada data aset.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>
