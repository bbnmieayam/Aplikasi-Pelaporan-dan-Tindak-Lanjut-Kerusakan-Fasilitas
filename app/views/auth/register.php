<?php
// HALAMAN DAFTAR AKUN
// Data dikirim ke halaman ini juga, diproses di AuthController::register().
// Akun yang dibuat dari sini selalu berperan "pelapor".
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
        <h2>Daftar akun</h2>
        <label>Nama <input name="nama" required></label>
        <label>Email <input type="email" name="email" required></label>
        <label>Password <input type="password" name="password" required></label>
        <label>Ulangi password <input type="password" name="konfirmasi" required></label>
        <button>Daftar</button>
        <p>Sudah punya akun? <a href="<?php echo base_url('index.php?page=auth&aksi=login'); ?>">Masuk</a></p>
    </form>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
