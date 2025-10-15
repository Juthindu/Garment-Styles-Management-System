<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;


$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$todayDate = date('Y-m-d');
$sheet->setTitle('Packing_Report_' . $todayDate);

// Title row
$sheet->mergeCells('A1:E1');
$sheet->setCellValue('A1', 'Packing Report - ' . $todayDate);
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
$sheet->getStyle('A1:E1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('A2', 'No');
$sheet->setCellValue('B2', 'Date');
$sheet->setCellValue('C2', 'Quantity');
$sheet->setCellValue('D2', 'Incentive');
$sheet->setCellValue('E2', 'Employees');

$sheet->getStyle('A2:E2')->getFont()->setBold(true);
$sheet->getStyle('A2:E2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$row = 3;
foreach ($allData as $data) {
    $sheet->setCellValue('A'.$row, $data['no']);
    $sheet->setCellValue('B'.$row, $data['date']);
    $sheet->setCellValue('C'.$row, $data['quantity']);
    $sheet->setCellValue('D'.$row, $data['incentive']);
    $employees = implode(', ', array_column($data['packing_employees'], 'etf_no'));
    $sheet->setCellValue('E'.$row, $employees);
    $row++;
}

foreach (range('A', 'E') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

$writer = new Xlsx($spreadsheet);
$fileName = 'Packing_Report_' . $todayDate . '.xlsx';
$fileName = str_replace(' ', '_', $fileName);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$fileName\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
