<?php
require __DIR__ . '/../layout/header.php';

$role   = user_login()['role']; 
$status = $data['status'];        

$alamatFoto = base_url('uploads/' . rawurlencode($data['foto']));
$waktu      = date('d/m/Y H:i', strtotime($data['waktu_lapor']));

$urutanTahap = ['menunggu', 'dikonfirmasi', 'diproses', 'diperbaiki', 'selesai'];

$butuhCatatan = false;
$labelCatatan = '';


$posisiSekarang = 0;
foreach ($urutanTahap as $nomor => $namaTahap) {
    if ($namaTahap === $status) {
        $posisiSekarang = $nomor;
    }
}

$teksTombol = '';
if ($status === 'menunggu' && $role === 'admin') {
    $teksTombol = 'Konfirmasi Valid & Teruskan ke Teknisi';
    $butuhCatatan = true;
    $labelCatatan = 'Catatan validasi admin (opsional)';
} elseif ($status === 'dikonfirmasi' && $role === 'teknisi') {
    $teksTombol = 'Mulai Proses Perbaikan';
} elseif ($status === 'diproses' && $role === 'teknisi') {
    $teksTombol = 'Kirim Update Progress ke Admin';
    $butuhCatatan = true;
    $labelCatatan = 'Catatan hasil perbaikan untuk admin (wajib)';
} elseif ($status === 'diperbaiki' && $role === 'admin') {
    $teksTombol = 'Verifikasi Selesai & Kabari Pelapor';
}
?>
<p><a class="kembali" href="<?php echo base_url('index.php?c=laporan'); ?>">&larr; Daftar laporan</a></p>

<article class="dua rinci">
    <div>
        <h1><?php echo e($data['nama_kategori']); ?> di <?php echo e($data['lokasi']); ?></h1>
        <p><span class="status <?php echo e($status); ?>"><?php echo e(ucfirst($status)); ?></span></p>
        <p>Dilaporkan oleh <?php echo e($data['nama_pelapor']); ?>, <?php echo $waktu; ?></p>

        <p><?php echo nl2br(e($data['deskripsi'])); ?></p>

        <?php if (!empty($data['catatan_admin'])) { ?>
            <p><strong>Catatan Admin:</strong><br><?php echo nl2br(e($data['catatan_admin'])); ?></p>
        <?php } ?>

        <?php if (!empty($data['catatan_teknisi'])) { ?>
            <p><strong>Catatan Progress Teknisi:</strong><br><?php echo nl2br(e($data['catatan_teknisi'])); ?></p>
        <?php } ?>

        <img class="foto" src="<?php echo $alamatFoto; ?>" alt="Foto bukti kerusakan">
    </div>

    <aside>
        <h2>Progres</h2>
        <ol class="alur">
            <?php foreach ($urutanTahap as $nomor => $namaTahap) { ?>
                <?php
                $kelasTahap = '';
                if ($nomor <= $posisiSekarang) {
                    $kelasTahap = 'lewat';
                }
                ?>
                <li class="<?php echo $kelasTahap; ?>"><?php echo e(ucfirst($namaTahap)); ?></li>
            <?php } ?>
        </ol>

        <?php if ($teksTombol !== '') { ?>
            <form method="post" action="<?php echo base_url('index.php?c=laporan&aksi=ubahStatus'); ?>">
                <input type="hidden" name="id" value="<?php echo intval($data['id']); ?>">
                <input type="hidden" name="dari" value="<?php echo e($status); ?>">

                <?php if ($butuhCatatan) { ?>
                    <label>
                        <?php echo e($labelCatatan); ?>
                        <textarea name="catatan" rows="3" <?php echo $status === 'diproses' ? 'required' : ''; ?>></textarea>
                    </label>
                <?php } ?>

                <button><?php echo e($teksTombol); ?></button>
            </form>
        <?php } ?>
    </aside>
</article>
<?php require __DIR__ . '/../layout/footer.php'; ?>