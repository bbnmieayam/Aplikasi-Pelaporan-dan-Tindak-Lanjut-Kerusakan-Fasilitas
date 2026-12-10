<?php
require __DIR__ . '/../layout/header.php';

$u = user_login();

$statusAktif = '';
if (isset($status)) {
    $statusAktif = $status;
}

$daftarFilter = [
    ''             => 'Semua',
    'menunggu'     => 'Menunggu',
    'dikonfirmasi' => 'Dikonfirmasi',
    'diproses'     => 'Diproses',
    'diperbaiki'   => 'Diperbaiki',
    'selesai'      => 'Selesai',
];

if ($u['role'] === 'teknisi') {
    unset($daftarFilter['menunggu']);
}

?>
<div class="judul">
    <h1>Daftar laporan</h1>

    <?php if ($u['role'] === 'pelapor') { ?>
        <a class="tombol" href="<?php echo base_url('index.php?c=laporan&aksi=tambah'); ?>">Buat laporan</a>
    <?php } ?>
</div>

<p class="filter">
    <?php foreach ($daftarFilter as $kode => $label) { ?>
        <?php
        $linkTab = base_url('index.php?c=laporan');
        if ($kode !== '') {
            $linkTab = $linkTab . '&status=' . $kode;
        }

        $kelasTab = '';
        if ($statusAktif === $kode) {
            $kelasTab = 'aktif';
        }
        ?>
        <a class="<?php echo $kelasTab; ?>" href="<?php echo $linkTab; ?>"><?php echo e($label); ?></a>
    <?php } ?>
</p>

<label>Cari laporan <input type="search" id="cari" placeholder="Lokasi, kategori, atau pelapor"></label>

<div class="gulir">
<table class="daftar">
    <tr><th>Lokasi</th><th>Waktu</th><th>Pelapor</th><th>Status</th><th>Aksi</th></tr>

    <?php foreach ($laporan as $l) { ?>
        <?php
        $idLaporan = intval($l['id']);

        $laporanMilikSendiri = false;
        if (intval($l['user_id']) === intval($u['id']) && $l['status'] === 'menunggu') {
            $laporanMilikSendiri = true;
        }

        $bolehEdit  = false;
        $bolehHapus = false;
        if ($u['role'] === 'pelapor' && $laporanMilikSendiri) {
            $bolehEdit  = true;
            $bolehHapus = true;
        }
        if ($u['role'] === 'admin' && $l['status'] === 'menunggu') {
            $bolehHapus = true;   
        }

        $linkDetail = base_url('index.php?c=laporan&aksi=detail&id=' . $idLaporan);
        $linkEdit   = base_url('index.php?c=laporan&aksi=edit&id=' . $idLaporan);
        $linkHapus  = base_url('index.php?c=laporan&aksi=hapus');

        $waktu = date('d/m/Y H:i', strtotime($l['waktu_lapor']));
        ?>
        <tr>
            <td><strong><?php echo e($l['lokasi']); ?></strong><small><?php echo e($l['nama_kategori']); ?></small></td>
            <td data-label="Waktu"><?php echo $waktu; ?></td>
            <td data-label="Pelapor"><?php echo e($l['nama_pelapor']); ?></td>
            <td data-label="Status"><span class="status <?php echo e($l['status']); ?>"><?php echo e(ucfirst($l['status'])); ?></span></td>
            <td class="aksi">
                <a href="<?php echo $linkDetail; ?>">Detail</a>

                <?php if ($bolehEdit) { ?>
                    <a href="<?php echo $linkEdit; ?>">Edit</a>
                <?php } ?>

                <?php if ($bolehHapus) { ?>
                    <form method="post" action="<?php echo $linkHapus; ?>" data-konfirmasi="Hapus laporan ini?">
                        <input type="hidden" name="id" value="<?php echo $idLaporan; ?>">
                        <button class="hapus">Hapus</button>
                    </form>
                <?php } ?>
            </td>
        </tr>
    <?php } // akhir foreach laporan ?>

    <?php if (count($laporan) === 0) { ?>
        <tr><td colspan="5">Belum ada laporan.</td></tr>
    <?php } ?>
</table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>