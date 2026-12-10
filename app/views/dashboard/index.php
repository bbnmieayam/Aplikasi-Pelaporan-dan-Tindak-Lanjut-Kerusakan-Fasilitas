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
    $linkTombol = base_url('index.php?c=laporan&aksi=tambah');
} elseif ($user['role'] === 'admin') {
    $keterangan = 'Laporan berstatus menunggu perlu Anda konfirmasi.';
    $teksTombol = 'Buka daftar laporan';
    $linkTombol = base_url('index.php?c=laporan');
} else {
    $keterangan = 'Laporan yang sudah dikonfirmasi admin.';
    $teksTombol = 'Buka daftar laporan';
    $linkTombol = base_url('index.php?c=laporan');
}
?>

<?php if (!empty($notifikasi)) { ?>
    <?php foreach ($notifikasi as $n) { ?>
        <div class="flash" style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:16px;">
            <span>
                <?php echo e($n['pesan']); ?>
                <a href="<?php echo base_url('index.php?c=laporan&aksi=detail&id=' . intval($n['laporan_id'])); ?>">Lihat detail</a>
            </span>
            <form method="post" action="<?php echo base_url('index.php?c=laporan&aksi=bacaNotifikasi'); ?>" style="margin:0;">
                <input type="hidden" name="id" value="<?php echo intval($n['id']); ?>">
                <button type="submit">Tutup</button>
            </form>
        </div>
    <?php } ?>
<?php } ?>

<div class="dua">
    <section>
        <h1 class="besar">Halo, <?php echo e($user['nama']); ?>.</h1>
        <p class="redup"><?php echo e($keterangan); ?></p>
        <a class="tombol" href="<?php echo $linkTombol; ?>"><?php echo e($teksTombol); ?></a>
    </section>

    <ul class="rekap">
        <?php foreach ($statistik as $namaStatus => $jumlah) { ?>
            <?php
            $linkFilter = base_url('index.php?c=laporan&status=' . $namaStatus);
            ?>
            <li>
                <a href="<?php echo $linkFilter; ?>">
                    <span class="status <?php echo e($namaStatus); ?>"><?php echo e(ucfirst($namaStatus)); ?></span>
                    <strong><?php echo intval($jumlah); ?></strong>
                    <meter min="0" max="<?php echo $total; ?>" value="<?php echo intval($jumlah); ?>"></meter>
                </a>
            </li>
        <?php }?>
    </ul>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>