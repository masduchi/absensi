<?php
class Controller {
    public function model($model) {
        // Pastikan model yang dipanggil sesuai dengan file yang ada
        $modelFile = '../app/models/' . $model . '.php';
        if (!file_exists($modelFile)) {
            // Coba dengan huruf kecil semua
            $modelFile = '../app/models/' . strtolower($model) . '.php';
            $modelClass = ucfirst(strtolower($model));
        } else {
            $modelClass = $model;
        }
        require_once $modelFile;
        return new $modelClass();
    }
    public function view($view, $data = []) {
        if (!empty($data)) extract($data);
        require_once '../app/views/' . $view . '.php';
    }
}
