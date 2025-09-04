<?php
class ApiGetTempUid {
    public static function getLastUid() {
        require_once __DIR__ . '/../models/ApiGetTempUidModel.php';
        $model = new ApiGetTempUidModel();
        return $model->getLastUid();
    }
}
