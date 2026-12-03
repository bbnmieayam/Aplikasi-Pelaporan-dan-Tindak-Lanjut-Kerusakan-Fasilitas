<?php
class Controller{
    protected function model(string $nama): object {
        require_once BASE_PATH . "/app/models/{$nama}.php";
        return new $nama();
    }

    protected function view(string $path, array $data = []): void{
        extract($data);
        require BASE_PATH . "/app/views/{$path}.php";
    }

    protected function redirect(string $url): void{
        header('Location: ' . base_url($url));
        exit;
    }
}