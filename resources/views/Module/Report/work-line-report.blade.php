<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// Create spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$todayDate = date('Y-m-d');
$sheet->setTitle('Line Report ' . $todayDate);

// Title row
$sheet->mergeCells('A1:F1');
$sheet->setCellValue('A1', 'Working Line Report - ' . $todayDate);

$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
$sheet->getStyle('A1:F1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Table headers
$sheet->setCellValue('A2', 'No');
$sheet->setCellValue('B2', 'Line Number');
$sheet->setCellValue('C2', 'Machines');
$sheet->setCellValue('D2', 'Date');
$sheet->setCellValue('E2', 'Employee ETF No');
$sheet->setCellValue('F2', 'Workers');

$sheet->getStyle('A2:F2')->getFont()->setBold(true);
$sheet->getStyle('A2:F2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Fill rows
$row = 3;
foreach ($allData as $data) {
    $sheet->setCellValue('A' . $row, $data['no']);
    $sheet->setCellValue('B' . $row, $data['line_number']);
    $sheet->setCellValue('C' . $row, $data['machines']);
    $sheet->setCellValue('D' . $row, $data['date']);
    $sheet->setCellValue('E' . $row, $data['employee_etf_no']);
    $sheet->setCellValue('F' . $row, $data['workers']); // Comma-separated string
    $row++;
}

// Auto-size columns
foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Output file
$writer = new Xlsx($spreadsheet);
$fileName = 'Working_Line_Report_' . $todayDate . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$fileName\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
