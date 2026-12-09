<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="judul">
    <h1>Kategori fasilitas</h1>
    <a class="tombol" href="<?= base_url('index.php?page=kategori&aksi=tambah') ?>">Tambah kategori</a>
</div>
<div class="gulir">
<table>
    <tr><th>Nama kategori</th><th>Aksi</th></tr>
    <?php foreach ($kategori as $k): ?>
    <tr>
        <td><?= e($k['nama_kategori']) ?></td>
        <td class="aksi">
            <a href="<?= base_url('index.php?page=kategori&aksi=edit&id=' . (int) $k['id']) ?>">Edit</a>
            <form method="post" action="<?= base_url('index.php?page=kategori&aksi=hapus') ?>" data-konfirmasi="Hapus kategori ini?">
                <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
                <button class="hapus">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$kategori): ?><tr><td colspan="2">Belum ada kategori.</td></tr><?php endif; ?>
</table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
