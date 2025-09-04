<?php
class ApiUid {
    public static function simpanUid($uid) {
        require_once __DIR__ . '/../models/ApiUidModel.php';
        $model = new ApiUidModel();
        return $model->simpanUid($uid);
    }
}
