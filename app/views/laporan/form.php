<?php require __DIR__ . '/../layout/header.php';
$edit = isset($data['id']); ?>
<form method="post" enctype="multipart/form-data" class="kotak">
    <h1><?= e($judul) ?></h1>
    <label>Kategori
        <select name="kategori_id" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= (int) $k['id'] ?>" <?= $edit && $data['kategori_id'] == $k['id'] ? 'selected' : '' ?>>
                    <?= e($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Lokasi <input name="lokasi" maxlength="50" required value="<?= e($data['lokasi'] ?? '') ?>"></label>
    <label>Deskripsi (minimal 10 karakter) <textarea name="deskripsi" rows="5" minlength="10"
            required><?= e($data['deskripsi'] ?? '') ?></textarea></label>
    <label>Foto bukti (JPG/PNG, maks. 2 MB<?= $edit ? ', kosongkan jika tidak diganti' : '' ?>)
        <input type="file" name="foto" id="foto" accept="image/jpeg,image/png" <?= $edit ? '' : 'required' ?>>
    </label>
    <img class="foto" id="preview" alt="Pratinjau foto" <?= $edit ? 'src="' . base_url('uploads/' . rawurlencode($data['foto'])) . '"' : 'hidden' ?>>
    <button><?= $edit ? 'Simpan perubahan' : 'Kirim laporan' ?></button>
    <a href="<?= base_url('index.php?page=laporan') ?>">Batal</a>
</form>
<?php require __DIR__ . '/../layout/footer.php'; ?>