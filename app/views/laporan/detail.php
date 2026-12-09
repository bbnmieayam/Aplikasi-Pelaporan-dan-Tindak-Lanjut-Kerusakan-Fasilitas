<?php require __DIR__ . '/../layout/header.php'; ?>
<p><a href="<?= base_url('index.php?page=laporan') ?>">&larr; Daftar laporan</a></p>
<article class="dua rinci">
    <div>
        <h1><?= e($data['nama_kategori']) ?> di <?= e($data['lokasi']) ?></h1>
        <p><span class="status <?= e($data['status']) ?>"><?= e(ucfirst($data['status'])) ?></span></p>
        <p>Dilaporkan oleh <?= e($data['nama_pelapor']) ?>, <?= date('d/m/Y H:i', strtotime($data['waktu_lapor'])) ?>
        </p>
        <p><?= nl2br(e($data['deskripsi'])) ?></p>
        <img class="foto" src="<?= base_url('uploads/' . rawurlencode($data['foto'])) ?>" alt="Foto bukti kerusakan">
    </div>
    <aside>
        <h2>Progres</h2>
        <ol class="alur">
            <?php $tahap = ['menunggu', 'dikonfirmasi', 'diterima', 'diproses', 'selesai'];
            $kini = array_search($data['status'], $tahap); ?>
            <?php foreach ($tahap as $i => $t): ?>
                <li class="<?= $i <= $kini ? 'lewat' : '' ?>"><?= ucfirst($t) ?></li>
            <?php endforeach; ?>
        </ol>
        <?php $langkah = LaporanController::ALUR[$data['status']] ?? null; ?>
        <?php if ($langkah && $langkah[0] === user_login()['role']): ?>
            <form method="post" action="<?= base_url('index.php?page=laporan&aksi=ubahStatus') ?>">
                <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
                <input type="hidden" name="dari" value="<?= e($data['status']) ?>">
                <button><?= e($langkah[2]) ?></button>
            </form>
        <?php endif; ?>
    </aside>
</article>
<?php require __DIR__ . '/../layout/footer.php'; ?>