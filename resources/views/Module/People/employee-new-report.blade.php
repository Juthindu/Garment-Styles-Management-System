<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Modules\Employee\Entities\Employee; 

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$todayDate = date('Y-m-d');
$sheet->setTitle('New_employees ' . $todayDate);

// Title
$sheet->mergeCells('A1:I1');
$sheet->setCellValue('A1', 'New Employee Report');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
$sheet->getStyle('A1:I1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

// Table Headers
$sheet->setCellValue('A2', 'ETF No');
$sheet->setCellValue('B2', 'First Name');
$sheet->setCellValue('C2', 'Last Name');
$sheet->setCellValue('D2', 'Position');
$sheet->setCellValue('E2', 'Phone Number');
$sheet->setCellValue('F2', 'Address');
$sheet->setCellValue('G2', 'NIC');
$sheet->setCellValue('H2', 'Birthday');
$sheet->setCellValue('I2', 'Status');

$sheet->getStyle('A2:I2')->getFont()->setBold(true);

$row = 3;
foreach ($allData as $employee) {
    $sheet->setCellValue('A' . $row, $employee['etf_no']);
    $sheet->setCellValue('B' . $row, $employee['first_name']);
    $sheet->setCellValue('C' . $row, $employee['last_name']);
    $sheet->setCellValue('D' . $row, $employee['position']);
    $sheet->setCellValue('E' . $row, $employee['phone_number']);
    $sheet->setCellValue('F' . $row, $employee['address']);
    use PhpOffice\PhpSpreadsheet\Cell\DataType;

$sheet->setCellValueExplicit(
    'G' . $row,
    $employee['nic'],
    DataType::TYPE_STRING
);

    $sheet->setCellValue('H' . $row, $employee['birthday']);
    $sheet->setCellValue('I' . $row, $employee['status']);
    $row++;
}

// Auto sizing
foreach (range('A', 'I') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Output file
$writer = new Xlsx($spreadsheet);
$fileName = 'New_employee_Report_' . $todayDate . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$fileName\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;

