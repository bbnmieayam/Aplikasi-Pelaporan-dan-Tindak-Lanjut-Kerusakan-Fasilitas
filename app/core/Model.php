<?php
class Model {
    protected PDO $db;
    protected string $table = '';

    public function __construct(){
        $this->db = Database::koneksi();
    }

    public function semua(): array{
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY id DESC")->fetchAll();
    }

    public function cari(int $id): array|false{
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function hapus(int $id): bool{
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}