<?php
require_once dirname(__DIR__) . '/../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

class PHPExcelHelper {
    public static function readXLS($filePath) {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = [];
        foreach ($sheet->getRowIterator() as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            $rowData = [];
            foreach ($cellIterator as $cell) {
                $rowData[] = trim($cell->getValue());
            }
            $rows[] = $rowData;
        }
        return $rows;
    }
}
