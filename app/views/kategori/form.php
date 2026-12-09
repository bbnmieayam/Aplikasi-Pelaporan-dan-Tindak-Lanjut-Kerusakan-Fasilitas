<?php require __DIR__ . '/../layout/header.php'; ?>
<form method="post" class="kotak sempit">
    <h1><?= e($judul) ?></h1>
    <label>Nama kategori <input name="nama_kategori" maxlength="50" required value="<?= e($data['nama_kategori'] ?? '') ?>"></label>
    <button>Simpan</button>
    <a href="<?= base_url('index.php?page=kategori') ?>">Batal</a>
</form>
<?php require __DIR__ . '/../layout/footer.php'; ?>
