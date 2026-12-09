<?php require __DIR__ . '/../layout/header.php'; ?>
<?php if ($user['role'] === 'teknisi') unset($statistik['menunggu']); $total = max(1, array_sum($statistik)); ?>
<div class="dua">
    <section>
        <h1 class="besar">Halo, <?= e($user['nama']) ?>.</h1>
        <p class="redup"><?= $user['role'] === 'pelapor' ? 'Perkembangan laporan yang Anda kirim.' : ($user['role'] === 'admin' ? 'Laporan berstatus menunggu perlu Anda konfirmasi.' : 'Laporan yang sudah dikonfirmasi admin.') ?></p>
        <a class="tombol" href="<?= base_url('index.php?page=laporan' . ($user['role'] === 'pelapor' ? '&aksi=tambah' : '')) ?>"><?= $user['role'] === 'pelapor' ? 'Buat laporan' : 'Buka daftar laporan' ?></a>
    </section>
    <ul class="rekap">
        <?php foreach ($statistik as $s => $jumlah): ?>
        <li><a href="<?= base_url('index.php?page=laporan&status=' . $s) ?>">
            <span class="status <?= e($s) ?>"><?= e(ucfirst($s)) ?></span>
            <strong><?= (int) $jumlah ?></strong>
            <meter min="0" max="<?= $total ?>" value="<?= (int) $jumlah ?>"></meter>
        </a></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
