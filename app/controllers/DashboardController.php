<?php
class DashboardController extends Controller {
    public function index(): void {
        wajib_login();
        $user   = user_login();
        $laporan = $this->model('Laporan');

        $userId = $user['role'] === 'pelapor' ? (int) $user['id'] : null;

        $this->view('dashboard/index', [
            'judul'     => 'Dashboard',
            'user'      => $user,
            'statistik' => $laporan->statistik($userId),
        ]);
    }
}