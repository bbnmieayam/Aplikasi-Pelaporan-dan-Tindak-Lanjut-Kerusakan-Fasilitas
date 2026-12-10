<?php
class DashboardController extends Controller {
    public function index(): void {
        wajib_login();
        $user   = user_login();
        $laporan = $this->model('Laporan');
        $notifikasiModel = $this->model('Notifikasi');
        $notifikasi = $user['role'] === 'pelapor' ? $notifikasiModel->belumDibaca((int) $user['id']) : [];

        $userId = $user['role'] === 'pelapor' ? (int) $user['id'] : null;

        $this->view('dashboard/index', [
            'judul'     => 'Dashboard',
            'user'      => $user,
            'statistik' => $laporan->statistik($userId),
            'notifikasi' => $notifikasi,
        ]);
    }
}