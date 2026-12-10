<?php
// HALAMAN LOGIN
// Form tidak punya action, jadi data dikirim ke alamat halaman ini juga.
// Prosesnya ada di AuthController::login() (bagian "kalau method POST").
require __DIR__ . '/../layout/header.php';
?>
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
        <h2>Masuk</h2>
        <label>Email <input type="email" name="email" required></label>
        <label>Password <input type="password" name="password" required></label>
        <button>Masuk</button>
        <p>Belum punya akun? <a href="<?php echo base_url('index.php?page=auth&aksi=register'); ?>">Daftar</a></p>
    </form>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
