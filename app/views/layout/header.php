<?php

$u     = user_login();  
$flash = get_flash();  

$judulHalaman = 'Pelaporan Fasilitas';
if (isset($judul)) {
    $judulHalaman = $judul;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($judulHalaman); ?> | Pelaporan Fasilitas</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body>
<header class="bar">
    <a class="merek" href="<?php echo base_url('index.php'); ?>">Lapor Fasilitas <small>Sarana &amp; prasarana kampus</small></a>

    <?php if ($u) { ?>
    <nav>
        <a href="<?php echo base_url('index.php?page=dashboard'); ?>">Dashboard</a>
        <a href="<?php echo base_url('index.php?page=laporan'); ?>">Laporan</a>

        <?php if ($u['role'] === 'admin') { ?>
            <!-- menu Kategori hanya untuk admin -->
            <a href="<?php echo base_url('index.php?page=kategori'); ?>">Kategori</a>
        <?php } ?>

        <span class="akun"><?php echo e($u['nama']); ?> (<?php echo e($u['role']); ?>)</span>
        <a class="keluar" href="<?php echo base_url('index.php?page=auth&aksi=logout'); ?>">Keluar</a>
    </nav>
    <?php } ?>
</header>
<main>

<?php if ($flash) { ?>
    <p class="flash <?php echo e($flash['tipe']); ?>" role="alert"><?php echo e($flash['pesan']); ?></p>
<?php } ?>
