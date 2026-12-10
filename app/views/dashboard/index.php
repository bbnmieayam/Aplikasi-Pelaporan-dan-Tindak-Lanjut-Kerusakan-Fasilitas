<?php
require __DIR__ . '/../layout/header.php';

if ($user['role'] === 'teknisi') {
    unset($statistik['menunggu']);
}


$total = array_sum($statistik);
if ($total < 1) {
    $total = 1;
}

if ($user['role'] === 'pelapor') {
    $keterangan = 'Perkembangan laporan yang Anda kirim.';
    $teksTombol = 'Buat laporan';
    $linkTombol = base_url('index.php?page=laporan&aksi=tambah');
} elseif ($user['role'] === 'admin') {
    $keterangan = 'Laporan berstatus menunggu perlu Anda konfirmasi.';
    $teksTombol = 'Buka daftar laporan';
    $linkTombol = base_url('index.php?page=laporan');
} else {
    // teknisi
    $keterangan = 'Laporan yang sudah dikonfirmasi admin.';
    $teksTombol = 'Buka daftar laporan';
    $linkTombol = base_url('index.php?page=laporan');
}
?>
<div class="dua">
    <section>
        <h1 class="besar">Halo, <?php echo e($user['nama']); ?>.</h1>
        <p class="redup"><?php echo e($keterangan); ?></p>
        <a class="tombol" href="<?php echo $linkTombol; ?>"><?php echo e($teksTombol); ?></a>
    </section>

    <ul class="rekap">
        <?php foreach ($statistik as $namaStatus => $jumlah) { ?>
            <?php
            $linkFilter = base_url('index.php?page=laporan&status=' . $namaStatus);
            ?>
            <li>
                <a href="<?php echo $linkFilter; ?>">
                    <span class="status <?php echo e($namaStatus); ?>"><?php echo e(ucfirst($namaStatus)); ?></span>
                    <strong><?php echo intval($jumlah); ?></strong>
                    <meter min="0" max="<?php echo $total; ?>" value="<?php echo intval($jumlah); ?>"></meter>
                </a>
            </li>
        <?php } // akhir foreach ?>
    </ul>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
