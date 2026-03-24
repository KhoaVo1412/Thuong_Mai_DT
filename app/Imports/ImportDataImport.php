<?php

namespace App\Imports;

use App\Models\ImportData;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToModel;

use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ImportDataImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if ($this->isRowEmpty($row)) {
            return null; // Skip this row
        }
        $ngay_sinh = $row['ngay_sinh'] ?? null;
        // Check if the date is in Excel serial number format
        if (is_numeric($ngay_sinh)) {
            $ngay_sinh = Date::excelToDateTimeObject($ngay_sinh)->format('Y-m-d');
        } else {
            // If it's not a numeric value, leave it as is or handle it appropriately
            $ngay_sinh = null; // Or some other default value or handling
        }
        $maqr = trim($row['macn'] ?? '') . '--' .
            trim($row['ho_ten'] ?? '') . '--' .
            trim($row['gioi_tinh'] ?? '') . '--' .
            trim($ngay_sinh ?? '') . '--' .
            trim($row['cmnd'] ?? '') . '--' .
            trim($row['huyen'] ?? '');

        return new ImportData([
            'so_to' => $row['so_to'],
            'so_phong' => $row['so_phong'] ?: 'unknown', // Default to 'unknown' if empty
            'don_vi' => $row['don_vi'] ?? null,
            'chuc_vu' => $row['chuc_vu'] ?? null,
            'ho_ten' => $row['ho_ten'],
            'gioi_tinh' => $row['gioi_tinh'],
            'ngay_sinh' => $ngay_sinh,
            'cmnd' => $row['cmnd'] ?? null,
            'quan_he' => $row['quan_he'] ?? null,
            'ghi_chu' => $row['ghi_chu'] ?? null,
            'thon' => $row['thon'] ?? null,
            'xa' => $row['xa'] ?? null,
            'huyen' => $row['huyen'] ?? null,
            'tinh' => $row['tinh'] ?? null,
            'so_dien_thoai' => $row['so_dien_thoai'] ?? null,
            'macn' => $row['macn'],
            'face_id' => 'imports/' . $row['macn'] . '.jpg', // Set face_id dynamically
            'maqr' => $maqr ?? null,
            'status' => $row['status'] ?? null,
            'tt_nv' => $row['tt_nv'] ?? null,
        ]);
    }
    private function isRowEmpty(array $row): bool
    {
        return empty(array_filter($row, function ($value) {
            return !is_null($value) && $value !== '';
        }));
    }
}
