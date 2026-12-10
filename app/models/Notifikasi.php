<?php
class Notifikasi extends Model {
    protected string $table = 'notifikasi';

    public function kirim(int $userId, int $laporanId, string $pesan): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO notifikasi (user_id, laporan_id, pesan) VALUES (:user_id, :laporan_id, :pesan)"
        );
        return $stmt->execute([
            'user_id'    => $userId,
            'laporan_id' => $laporanId,
            'pesan'      => $pesan,
        ]);
    }

    public function belumDibaca(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM notifikasi WHERE user_id = :user_id AND dibaca = 0 ORDER BY dibuat_pada DESC"
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function tandaiDibaca(int $id, int $userId): bool {
        $stmt = $this->db->prepare(
            "UPDATE notifikasi SET dibaca = 1 WHERE id = :id AND user_id = :user_id"
        );
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }
}