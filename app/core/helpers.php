<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function base_url(string $path = ''): string {
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    return $base . '/' . ltrim($path, '/');
}

function e(?string $teks): string{
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

function set_flash(string $tipe, string $pesan): void {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function get_flash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function sudah_login(): bool{
    return isset($_SESSION['user']);
}

function user_login(): ?array{
    return $_SESSION['user'] ?? null;
}

function wajib_login(): void{
    if (!sudah_login()) {
        set_flash('error', 'Silakan login terlebih dahulu.');
        header('Location: ' . base_url('index.php?page=auth&aksi=login'));
        exit;
    }
}

function wajib_role(array $role): void{
    wajib_login();
    if (!in_array($_SESSION['user']['role'], $role, true)) {
        http_response_code(403);
        die('Anda tidak punya akses ke halaman ini.');
    }
}