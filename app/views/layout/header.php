<?php $u = user_login(); $flash = get_flash(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul ?? 'Pelaporan Fasilitas') ?> | Pelaporan Fasilitas</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<header class="bar">
    <a class="merek" href="<?= base_url('index.php') ?>">Lapor Fasilitas <small>Sarana &amp; prasarana kampus</small></a>
    <?php if ($u): ?>
    <nav>
        <a href="<?= base_url('index.php?page=dashboard') ?>">Dashboard</a>
        <a href="<?= base_url('index.php?page=laporan') ?>">Laporan</a>
        <?php if ($u['role'] === 'admin'): ?>
        <a href="<?= base_url('index.php?page=kategori') ?>">Kategori</a>
        <?php endif; ?>
        <span class="akun"><?= e($u['nama']) ?> (<?= e($u['role']) ?>)</span>
        <a class="keluar" href="<?= base_url('index.php?page=auth&aksi=logout') ?>">Keluar</a>
    </nav>
    <?php endif; ?>
</header>
<main>
<?php if ($flash): ?>
    <p class="flash <?= e($flash['tipe']) ?>" role="alert"><?= e($flash['pesan']) ?></p>
<?php endif; ?>
