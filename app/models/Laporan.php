<?php
class Laporan extends Model {
    protected string $table = 'laporan';

    private const SELECT_RELASI =
        "SELECT l.*, u.nama AS nama_pelapor, k.nama_kategori
         FROM laporan l
         JOIN users u ON u.id = l.user_id
         JOIN kategori_fasilitas k ON k.id = l.kategori_id";

    public function semuaDenganRelasi(?int $userId = null, ?string $status = null, bool $khususTeknisi = false): array {
        $sql = self::SELECT_RELASI . " WHERE 1=1";
        $params = [];

        if ($userId !== null) {
            $sql .= " AND l.user_id = :user_id";
            $params['user_id'] = $userId;
        }
        if ($khususTeknisi) {
            $sql .= " AND l.status <> 'menunggu'";
        }
        if ($status !== null && $status !== '') {
            $sql .= " AND l.status = :status";
            $params['status'] = $status;
        }

        $stmt = $this->db->prepare($sql . " ORDER BY l.waktu_lapor DESC");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function cariDenganRelasi(int $id): array|false {
        $stmt = $this->db->prepare(self::SELECT_RELASI . " WHERE l.id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function buat(int $userId, int $kategoriId, string $lokasi, string $deskripsi, string $foto): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO laporan (user_id, kategori_id, lokasi, deskripsi, foto, status)
             VALUES (:user_id, :kategori_id, :lokasi, :deskripsi, :foto, 'menunggu')"
        );
        return $stmt->execute([
            'user_id'     => $userId,
            'kategori_id' => $kategoriId,
            'lokasi'      => $lokasi,
            'deskripsi'   => $deskripsi,
            'foto'        => $foto,
        ]);
    }

    public function ubah(int $id, int $kategoriId, string $lokasi, string $deskripsi, ?string $foto = null): bool {
        $sql = "UPDATE laporan SET kategori_id = :kategori_id, lokasi = :lokasi, deskripsi = :deskripsi";
        $params = [
            'kategori_id' => $kategoriId,
            'lokasi'      => $lokasi,
            'deskripsi'   => $deskripsi,
            'id'          => $id,
        ];

        if ($foto !== null) {
            $sql .= ", foto = :foto";
            $params['foto'] = $foto;
        }

        $stmt = $this->db->prepare($sql . " WHERE id = :id");
        return $stmt->execute($params);
    }

    public function ubahStatus(int $id, string $status, ?string $catatanAdmin = null, ?string $catatanTeknisi = null): bool {
        $sql = "UPDATE laporan SET status = :status";
        $params = ['status' => $status, 'id' => $id];

        if ($catatanAdmin !== null) {
            $sql .= ", catatan_admin = :catatan_admin";
            $params['catatan_admin'] = $catatanAdmin;
        }
        if ($catatanTeknisi) {
            $sql .= ", catatan_teknisi = :catatan_teknisi";
            $params['catatan_teknisi'] = $catatanTeknisi;
        }

        $stmt = $this->db->prepare($sql . " WHERE id = :id");
        return $stmt->execute($params);
    }

    public function statistik(?int $userId = null): array {
        $sql = "SELECT status, COUNT(*) AS jumlah FROM laporan";
        $params = [];
        if ($userId !== null) {
            $sql .= " WHERE user_id = :user_id";
            $params['user_id'] = $userId;
        }
        $stmt = $this->db->prepare($sql . " GROUP BY status");
        $stmt->execute($params);

        $hasil = ['menunggu' => 0, 'dikonfirmasi' => 0, 'diproses' => 0, 'diperbaiki' => 0, 'selesai' => 0];
        foreach ($stmt->fetchAll() as $baris) {
            if (isset($hasil[$baris['status']])) {
                $hasil[$baris['status']] = (int) $baris['jumlah'];
            }
        }
        return $hasil;
    }
}