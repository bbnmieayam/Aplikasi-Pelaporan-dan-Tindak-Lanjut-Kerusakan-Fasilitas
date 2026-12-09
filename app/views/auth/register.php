<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="masuk">
    <section>
        <h1 class="besar">Ada yang rusak di kampus? Catat di sini.</h1>
        <ol class="langkah">
            <li>Kirim lokasi, keterangan, dan foto.</li>
            <li>Admin memeriksa dan mengonfirmasi.</li>
            <li>Teknisi menerima lalu mengerjakan.</li>
            <li>Anda memantau sampai selesai.</li>
        </ol>
    </section>
    <form method="post" class="panel">
        <h2>Daftar akun</h2>
        <label>Nama <input name="nama" autocomplete="off" ...></label>
        <label>Email <input type="email" name="email" autocomplete="off" ...></label>
        <label>Password ... <input type="password" name="password" autocomplete="new-password" ...></label>
        <label>Ulangi password <input type="password" name="konfirmasi" autocomplete="new-password" ...></label>
        <button>Daftar</button>
        <p>Sudah punya akun? <a href="<?= base_url('index.php?page=auth&aksi=login') ?>">Masuk</a></p>
    </form>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>