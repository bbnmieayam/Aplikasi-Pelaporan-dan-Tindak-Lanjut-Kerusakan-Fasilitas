<?php

require __DIR__ . '/../layout/header.php';

$sedangEdit = false;
if (isset($data['id'])) {
    $sedangEdit = true;
}

$lokasi            = '';
$deskripsi         = '';
$kategoriTerpilih  = 0;
$alamatFotoLama    = '';
$petunjukFoto      = 'JPG/PNG, maks. 2 MB';

if ($sedangEdit) {
    $lokasi           = $data['lokasi'];
    $deskripsi        = $data['deskripsi'];
    $kategoriTerpilih = $data['kategori_id'];

    $alamatFotoLama   = base_url('uploads/' . rawurlencode($data['foto']));
    $petunjukFoto     = $petunjukFoto . ', kosongkan jika tidak diganti';
}
?>

<form method="post" enctype="multipart/form-data" class="kotak">
    <h1><?php echo e($judul); ?></h1>

    <label>Kategori
        <select name="kategori_id" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($kategori as $k) { ?>
                <?php
                $selected = '';
                if ($sedangEdit && $kategoriTerpilih == $k['id']) {
                    $selected = 'selected';
                }
                ?>
                <option value="<?php echo intval($k['id']); ?>" <?php echo $selected; ?>>
                    <?php echo e($k['nama_kategori']); ?>
                </option>
            <?php } ?>
        </select>
    </label>

    <label>Lokasi
        <input name="lokasi" maxlength="50" required value="<?php echo e($lokasi); ?>">
    </label>

    <label>Deskripsi (minimal 10 karakter)
        <textarea name="deskripsi" rows="5" minlength="10" required><?php echo e($deskripsi); ?></textarea>
    </label>

    <label>Foto bukti (format .png/.jpg/.jpeg) (<?php echo e($petunjukFoto); ?>)
        <?php if ($sedangEdit) { ?>

            <input type="file" name="foto" id="foto" accept="image/jpeg,image/png">
        <?php } else { ?>

            <input type="file" name="foto" id="foto" accept="image/jpeg,image/png" required>
        <?php } ?>
    </label>

    <?php if ($sedangEdit) { ?>
        <img class="foto" id="preview" alt="Pratinjau foto" src="<?php echo $alamatFotoLama; ?>">
    <?php } else { ?>
        <img class="foto" id="preview" alt="Pratinjau foto" hidden>
    <?php } ?>

    <?php
    $teksTombol = 'Kirim laporan';
    if ($sedangEdit) {
        $teksTombol = 'Simpan perubahan';
    }
    ?>
    <button><?php echo e($teksTombol); ?></button>
    <a class="batal" href="<?php echo base_url('index.php?c=laporan'); ?>">Batal</a>
</form>
<?php require __DIR__ . '/../layout/footer.php'; ?>