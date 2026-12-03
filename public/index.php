<?php
define('BASE_PATH', dirname(__DIR__));

session_start();

define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

require BASE_PATH . '/app/core/Controller.php';
require BASE_PATH . '/app/core/Database.php';
require BASE_PATH . '/app/core/helpers.php';
require BASE_PATH . '/app/core/Model.php';

Database::koneksi();
echo 'Koneksi berhasil!';

spl_autoload_register(function (string $kelas) {
    foreach (['core', 'models', 'controllers'] as $folder) {
        $file = BASE_PATH . "/app/$folder/$kelas.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

$daftar = [
    'auth'      => 'AuthController',
    'dashboard' => 'DashboardController',
    'kategori'  => 'KategoriController',
    'laporan'   => 'LaporanController',
];

$c = $_GET['c'] ?? 'dashboard';
$a = $_GET['a'] ?? 'index';

if (!isset($daftar[$c])) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}

$kelas = $daftar[$c];
$controller = new $kelas();

if (!preg_match('/^[a-z]+$/i', $a) || !method_exists($controller, $a) || !(new ReflectionMethod($controller, $a))->isPublic()) {
    http_response_code(404);
    exit('Aksi tidak ditemukan.');
}

$controller->$a();
