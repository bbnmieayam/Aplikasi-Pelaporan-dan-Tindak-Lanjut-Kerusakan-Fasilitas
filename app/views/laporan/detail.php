<?php
require __DIR__ . '/../layout/header.php';

$role   = user_login()['role']; 
$status = $data['status'];        

$alamatFoto = base_url('uploads/' . rawurlencode($data['foto']));
$waktu      = date('d/m/Y H:i', strtotime($data['waktu_lapor']));

$urutanTahap = ['menunggu', 'dikonfirmasi', 'diterima', 'diproses', 'selesai'];


$posisiSekarang = 0;
foreach ($urutanTahap as $nomor => $namaTahap) {
    if ($namaTahap === $status) {
        $posisiSekarang = $nomor;
    }
}

$teksTombol = '';
if ($status === 'menunggu' && $role === 'admin') {
    $teksTombol = 'Konfirmasi laporan';
} elseif ($status === 'dikonfirmasi' && $role === 'teknisi') {
    $teksTombol = 'Terima laporan';
} elseif ($status === 'diterima' && $role === 'teknisi') {
    $teksTombol = 'Mulai kerjakan';
} elseif ($status === 'diproses' && $role === 'teknisi') {
    $teksTombol = 'Tandai selesai';
}
?>
<p><a href="<?php echo base_url('index.php?page=laporan'); ?>">&larr; Daftar laporan</a></p>

<article class="dua rinci">
    <div>
        <h1><?php echo e($data['nama_kategori']); ?> di <?php echo e($data['lokasi']); ?></h1>
        <p><span class="status <?php echo e($status); ?>"><?php echo e(ucfirst($status)); ?></span></p>
        <p>Dilaporkan oleh <?php echo e($data['nama_pelapor']); ?>, <?php echo $waktu; ?></p>

        <p><?php echo nl2br(e($data['deskripsi'])); ?></p>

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
            <?php } // akhir foreach tahap ?>
        </ol>

        <?php if ($teksTombol !== '') { ?>
            <!-- Form ini hanya muncul untuk user yang memang berhak menekan tombolnya -->
            <form method="post" action="<?php echo base_url('index.php?page=laporan&aksi=ubahStatus'); ?>">
                <input type="hidden" name="id" value="<?php echo intval($data['id']); ?>">
                <!-- "dari" = status saat form dibuka. Controller membandingkannya supaya
                     klik ganda tidak melompati satu tahap -->
                <input type="hidden" name="dari" value="<?php echo e($status); ?>">
                <button><?php echo e($teksTombol); ?></button>
            </form>
        <?php } ?>
    </aside>
</article>
<?php require __DIR__ . '/../layout/footer.php'; ?>
