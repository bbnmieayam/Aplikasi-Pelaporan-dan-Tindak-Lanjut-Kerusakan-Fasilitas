<?php require __DIR__ . '/../layout/header.php'; $u = user_login(); ?>
<div class="judul">
    <h1>Daftar laporan</h1>
    <?php if ($u['role'] === 'pelapor'): ?>
    <a class="tombol" href="<?= base_url('index.php?page=laporan&aksi=tambah') ?>">Buat laporan</a>
    <?php endif; ?>
</div>
<p class="filter">
    <?php foreach (['' => 'Semua', 'menunggu' => 'Menunggu', 'dikonfirmasi' => 'Dikonfirmasi', 'diterima' => 'Diterima', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $k => $label): ?>
    <a class="<?= ($status ?? '') === $k ? 'aktif' : '' ?>" href="<?= base_url('index.php?page=laporan' . ($k ? "&status=$k" : '')) ?>"><?= $label ?></a>
    <?php endforeach; ?>
</p>
<label>Cari laporan <input type="search" id="cari" placeholder="Lokasi, kategori, atau pelapor"></label>
<div class="gulir">
<table class="daftar">
    <tr><th>Lokasi</th><th>Waktu</th><th>Pelapor</th><th>Status</th><th>Aksi</th></tr>
    <?php foreach ($laporan as $l): $milik = (int) $l['user_id'] === (int) $u['id'] && $l['status'] === 'menunggu'; ?>
    <tr>
        <td><strong><?= e($l['lokasi']) ?></strong><small><?= e($l['nama_kategori']) ?></small></td>
        <td data-label="Waktu"><?= date('d/m/Y H:i', strtotime($l['waktu_lapor'])) ?></td>
        <td data-label="Pelapor"><?= e($l['nama_pelapor']) ?></td>
        <td data-label="Status"><span class="status <?= e($l['status']) ?>"><?= e(ucfirst($l['status'])) ?></span></td>
        <td class="aksi">
            <a href="<?= base_url('index.php?page=laporan&aksi=detail&id=' . (int) $l['id']) ?>">Detail</a>
            <?php if ($u['role'] === 'pelapor' && $milik): ?>
            <a href="<?= base_url('index.php?page=laporan&aksi=edit&id=' . (int) $l['id']) ?>">Edit</a>
            <?php endif; ?>
            <?php if ($u['role'] === 'admin' || ($u['role'] === 'pelapor' && $milik)): ?>
            <form method="post" action="<?= base_url('index.php?page=laporan&aksi=hapus') ?>" data-konfirmasi="Hapus laporan ini?">
                <input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
                <button class="hapus">Hapus</button>
            </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$laporan): ?><tr><td colspan="5">Belum ada laporan.</td></tr><?php endif; ?>
</table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
