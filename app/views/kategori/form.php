<?php
require __DIR__ . '/../layout/header.php';

$namaKategori = '';
if (isset($data['nama_kategori'])) {
    $namaKategori = $data['nama_kategori'];
}
?>
<form method="post" class="kotak sempit">
    <h1><?php echo e($judul); ?></h1>
    <label>Nama kategori
        <input name="nama_kategori" maxlength="50" required value="<?php echo e($namaKategori); ?>">
    </label>
    <button>Simpan</button>
    <a class="batal" href="<?php echo base_url('index.php?c=kategori'); ?>">Batal</a>
</form>
<?php require __DIR__ . '/../layout/footer.php'; ?>