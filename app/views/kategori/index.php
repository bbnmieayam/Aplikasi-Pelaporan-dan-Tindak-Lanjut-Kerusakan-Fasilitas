<?php
require __DIR__ . '/../layout/header.php';
?>
<div class="judul">
    <h1>Kategori fasilitas</h1>
    <a class="tombol" href="<?php echo base_url('index.php?page=kategori&aksi=tambah'); ?>">Tambah kategori</a>
</div>

<div class="gulir">
<table>
    <tr><th>Nama kategori</th><th>Aksi</th></tr>

    <?php foreach ($kategori as $k) { ?>
        <?php
        $idKategori = intval($k['id']);
        $linkEdit   = base_url('index.php?page=kategori&aksi=edit&id=' . $idKategori);
        $linkHapus  = base_url('index.php?page=kategori&aksi=hapus');
        ?>
        <tr>
            <td><?php echo e($k['nama_kategori']); ?></td>
            <td class="aksi">
                <a href="<?php echo $linkEdit; ?>">Edit</a>

                <form method="post" action="<?php echo $linkHapus; ?>" data-konfirmasi="Hapus kategori ini?">
                    <input type="hidden" name="id" value="<?php echo $idKategori; ?>">
                    <button class="hapus">Hapus</button>
                </form>
            </td>
        </tr>
    <?php } // akhir foreach ?>

    <?php if (count($kategori) === 0) { ?>
        <tr><td colspan="2">Belum ada kategori.</td></tr>
    <?php } ?>
</table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
