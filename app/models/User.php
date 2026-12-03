<?php
class User extends Model {
    protected string $table = 'users';

    public function cariByEmail(string $email): array|false {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function emailTerdaftar(string $email): bool {
        return $this->cariByEmail($email) !== false;
    }

    public function buat(string $nama, string $email, string $password): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO users (nama, email, password, role)
             VALUES (:nama, :email, :password, 'pelapor')"
        );
        return $stmt->execute([
            'nama'     => $nama,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }
}