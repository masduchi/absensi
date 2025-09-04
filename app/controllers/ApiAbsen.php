<?php
class ApiAbsen {
    public static function prosesAbsen($uid, $nisn = '', $kelas = '') {
        require_once __DIR__ . '/../models/ApiAbsenModel.php';
        $model = new ApiAbsenModel();
        return $model->prosesAbsen($uid, $nisn, $kelas);
    }
}
