<?php
class KategoriController extends Controller {
    private KategoriFasilitas $kategori;

    public function __construct() {
        wajib_role(['admin']);
        $this->kategori = $this->model('KategoriFasilitas');
    }

    public function index(): void {
        $this->view('kategori/index', [
            'judul'    => 'Kategori Fasilitas',
            'kategori' => $this->kategori->semua(),
        ]);
    }

    public function tambah(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama_kategori'] ?? '');

            if ($nama === '') {
                set_flash('error', 'Nama kategori wajib diisi.');
            } elseif ($this->kategori->namaTerpakai($nama)) {
                set_flash('error', 'Nama kategori sudah ada.');
            } else {
                $this->kategori->buat($nama);
                set_flash('sukses', 'Kategori berhasil ditambahkan.');
            }
            $this->redirect('index.php?page=kategori');
        }

        $this->view('kategori/tambah', ['judul' => 'Tambah Kategori']);
    }

    public function edit(): void {
        $id   = (int) ($_GET['id'] ?? 0);
        $data = $this->kategori->cari($id);

        if (!$data) {
            set_flash('error', 'Kategori tidak ditemukan.');
            $this->redirect('index.php?page=kategori');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama_kategori'] ?? '');

            if ($nama === '') {
                set_flash('error', 'Nama kategori wajib diisi.');
                $this->redirect("index.php?page=kategori&aksi=edit&id=$id");
            }
            if ($this->kategori->namaTerpakai($nama, $id)) {
                set_flash('error', 'Nama kategori sudah ada.');
                $this->redirect("index.php?page=kategori&aksi=edit&id=$id");
            }

            $this->kategori->ubah($id, $nama);
            set_flash('sukses', 'Kategori berhasil diubah.');
            $this->redirect('index.php?page=kategori');
        }

        $this->view('kategori/edit', ['judul' => 'Edit Kategori', 'data' => $data]);
    }

    public function hapus(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?page=kategori');
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($this->kategori->dipakai($id)) {
            set_flash('error', 'Kategori tidak bisa dihapus karena masih dipakai laporan.');
        } else {
            $this->kategori->hapus($id);
            set_flash('sukses', 'Kategori berhasil dihapus.');
        }
        $this->redirect('index.php?page=kategori');
    }
}