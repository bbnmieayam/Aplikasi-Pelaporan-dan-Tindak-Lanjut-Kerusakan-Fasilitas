<?php
class LaporanController extends Controller {
    private Laporan $laporan;
    private KategoriFasilitas $kategori;

    private const STATUS_VALID = ['menunggu', 'dikonfirmasi', 'diterima', 'diproses', 'selesai'];

    // status sekarang => [role yang boleh menekan, status berikutnya, tulisan tombol]
    public const ALUR = [
        'menunggu'     => ['admin', 'dikonfirmasi', 'Konfirmasi laporan'],
        'dikonfirmasi' => ['teknisi', 'diterima', 'Terima laporan'],
        'diterima'     => ['teknisi', 'diproses', 'Mulai kerjakan'],
        'diproses'     => ['teknisi', 'selesai', 'Tandai selesai'],
    ];

    public function __construct() {
        wajib_login();
        $this->laporan  = $this->model('Laporan');
        $this->kategori = $this->model('KategoriFasilitas');
    }

    public function index(): void {
        $user   = user_login();
        $status = $_GET['status'] ?? null;
        if ($status !== null && !in_array($status, self::STATUS_VALID, true)) {
            $status = null;
        }

        $userId = $user['role'] === 'pelapor' ? (int) $user['id'] : null;

        $daftar = $this->laporan->semuaDenganRelasi($userId, $status);
        if ($user['role'] === 'teknisi') {   // teknisi hanya melihat yang sudah dikonfirmasi
            $daftar = array_filter($daftar, fn($l) => $l['status'] !== 'menunggu');
        }

        $this->view('laporan/index', [
            'judul'   => 'Daftar Laporan',
            'laporan' => $daftar,
            'status'  => $status,
        ]);
    }

    public function detail(): void {
        $data = $this->ambilLaporan();
        $this->view('laporan/detail', ['judul' => 'Detail Laporan', 'data' => $data]);
    }

    public function tambah(): void {
        wajib_role(['pelapor']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$kategoriId, $lokasi, $deskripsi, $error] = $this->bacaForm();

            if (!$error) {
                [$foto, $error] = $this->simpanFoto($_FILES['foto'] ?? null, true);
            }
            if ($error) {
                set_flash('error', $error);
                $this->redirect('index.php?page=laporan&aksi=tambah');
            }

            $this->laporan->buat((int) user_login()['id'], $kategoriId, $lokasi, $deskripsi, $foto);
            set_flash('sukses', 'Laporan berhasil dikirim.');
            $this->redirect('index.php?page=laporan');
        }

        $this->view('laporan/tambah', [
            'judul'    => 'Buat Laporan',
            'kategori' => $this->kategori->semua(),
        ]);
    }

    public function edit(): void {
        wajib_role(['pelapor']);
        $data = $this->ambilLaporan();

        if (!$this->bolehUbahHapus($data)) {
            set_flash('error', 'Laporan yang sudah diproses tidak bisa diubah.');
            $this->redirect('index.php?page=laporan');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$kategoriId, $lokasi, $deskripsi, $error] = $this->bacaForm();
            $fotoBaru = null;

            if (!$error) {
                [$fotoBaru, $error] = $this->simpanFoto($_FILES['foto'] ?? null, false);
            }
            if ($error) {
                set_flash('error', $error);
                $this->redirect("index.php?page=laporan&aksi=edit&id={$data['id']}");
            }

            $this->laporan->ubah((int) $data['id'], $kategoriId, $lokasi, $deskripsi, $fotoBaru);
            if ($fotoBaru !== null) {
                $this->hapusFile($data['foto']);   // buang foto lama
            }

            set_flash('sukses', 'Laporan berhasil diubah.');
            $this->redirect('index.php?page=laporan');
        }

        $this->view('laporan/edit', [
            'judul'    => 'Edit Laporan',
            'data'     => $data,
            'kategori' => $this->kategori->semua(),
        ]);
    }

    public function hapus(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?page=laporan');
        }

        $data = $this->ambilLaporan((int) ($_POST['id'] ?? 0));
        $user = user_login();

        $boleh = $user['role'] === 'admin'
              || ($user['role'] === 'pelapor' && $this->bolehUbahHapus($data));

        if (!$boleh) {
            set_flash('error', 'Anda tidak bisa menghapus laporan ini.');
            $this->redirect('index.php?page=laporan');
        }

        $this->laporan->hapus((int) $data['id']);
        $this->hapusFile($data['foto']);
        set_flash('sukses', 'Laporan berhasil dihapus.');
        $this->redirect('index.php?page=laporan');
    }

    public function ubahStatus(): void {
        wajib_role(['admin', 'teknisi']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?page=laporan');
        }

        $data    = $this->ambilLaporan((int) ($_POST['id'] ?? 0));
        $langkah = self::ALUR[$data['status']] ?? null;

        // 'dari' mencegah klik ganda melompati satu tahap
        if (!$langkah || $langkah[0] !== user_login()['role'] || ($_POST['dari'] ?? '') !== $data['status']) {
            set_flash('error', 'Status laporan sudah berubah atau Anda tidak punya akses.');
        } else {
            $this->laporan->ubahStatus((int) $data['id'], $langkah[1]);
            set_flash('sukses', 'Status laporan sekarang: ' . $langkah[1] . '.');
        }
        $this->redirect('index.php?page=laporan&aksi=detail&id=' . (int) $data['id']);
    }

    private function ambilLaporan(?int $id = null): array {
        $id   = $id ?? (int) ($_GET['id'] ?? 0);
        $data = $this->laporan->cariDenganRelasi($id);
        $user = user_login();

        if (!$data
            || ($user['role'] === 'pelapor' && (int) $data['user_id'] !== (int) $user['id'])
            || ($user['role'] === 'teknisi' && $data['status'] === 'menunggu')) {
            set_flash('error', 'Laporan tidak ditemukan.');
            $this->redirect('index.php?page=laporan');
        }
        return $data;
    }

    private function bolehUbahHapus(array $data): bool {
        return (int) $data['user_id'] === (int) user_login()['id']
            && $data['status'] === 'menunggu';
    }

    private function bacaForm(): array {
        $kategoriId = (int) ($_POST['kategori_id'] ?? 0);
        $lokasi     = trim($_POST['lokasi'] ?? '');
        $deskripsi  = trim($_POST['deskripsi'] ?? '');
        $error      = null;

        if (!$this->kategori->cari($kategoriId)) {
            $error = 'Pilih kategori fasilitas.';
        } elseif ($lokasi === '') {
            $error = 'Lokasi wajib diisi.';
        } elseif (mb_strlen($deskripsi) < 10) {
            $error = 'Deskripsi minimal 10 karakter.';
        }

        return [$kategoriId, $lokasi, $deskripsi, $error];
    }

    private function simpanFoto(?array $file, bool $wajib): array {
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return $wajib ? [null, 'Foto bukti wajib diunggah.'] : [null, null];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [null, 'Upload foto gagal.'];
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            return [null, 'Ukuran foto maksimal 2 MB.'];
        }

        $mime      = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $ekstensi  = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$mime] ?? null;
        if ($ekstensi === null) {
            return [null, 'Foto harus berformat JPG atau PNG.'];
        }

        $folder = BASE_PATH . '/public/uploads/';
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $nama = 'lap_' . bin2hex(random_bytes(8)) . '.' . $ekstensi;
        if (!move_uploaded_file($file['tmp_name'], $folder . $nama)) {
            return [null, 'Gagal menyimpan foto.'];
        }
        return [$nama, null];
    }

    private function hapusFile(?string $nama): void {
        if (!$nama) {
            return;
        }
        $path = BASE_PATH . '/public/uploads/' . basename($nama);
        if (is_file($path)) {
            unlink($path);
        }
    }
}