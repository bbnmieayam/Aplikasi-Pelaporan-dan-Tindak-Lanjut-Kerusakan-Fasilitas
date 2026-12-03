<?php
class KategoriFasilitas extends Model {
    protected string $table = 'kategori_fasilitas';

    public function semua(): array {
        return $this->db->query("SELECT * FROM kategori_fasilitas ORDER BY nama_kategori ASC")->fetchAll();
    }

    public function buat(string $nama): bool {
        $stmt = $this->db->prepare("INSERT INTO kategori_fasilitas (nama_kategori) VALUES (:nama)");
        return $stmt->execute(['nama' => $nama]);
    }

    public function ubah(int $id, string $nama): bool {
        $stmt = $this->db->prepare("UPDATE kategori_fasilitas SET nama_kategori = :nama WHERE id = :id");
        return $stmt->execute(['nama' => $nama, 'id' => $id]);
    }

    public function namaTerpakai(string $nama, int $kecualiId = 0): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM kategori_fasilitas WHERE nama_kategori = :nama AND id <> :id"
        );
        $stmt->execute(['nama' => $nama, 'id' => $kecualiId]);
        return $stmt->fetchColumn() > 0;
    }

    public function dipakai(int $id): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM laporan WHERE kategori_id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn() > 0;
    }
}