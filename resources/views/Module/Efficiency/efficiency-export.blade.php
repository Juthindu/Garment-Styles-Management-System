<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$todayDate = date('Y-m-d');
$sheet->setTitle('Efficiency_Export_' . $todayDate);

$sheet->mergeCells('A1:F1');
$sheet->setCellValue('A1', 'Efficiency Report');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
$sheet->getStyle('A1:F1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->mergeCells('A2:F2');
$sheet->setCellValue('A2', "Date: " . $todayDate);
$sheet->getStyle('A2')->getFont()->setBold(true);
$sheet->getStyle('A2:F2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('A3', 'Date');
$sheet->setCellValue('B3', 'ETF No');
$sheet->setCellValue('C3', 'Line Number');
$sheet->setCellValue('D3', 'Style Number');
$sheet->setCellValue('E3', 'Amount');
$sheet->setCellValue('F3', 'Employee Name');
$sheet->getStyle('A3:F3')->getFont()->setBold(true);

$row = 4;
foreach ($data as $efficiency) {
    $sheet->setCellValue('A' . $row, $efficiency['date']);
    $sheet->setCellValue('B' . $row, $efficiency['etf_no']);
    $sheet->setCellValue('C' . $row, $efficiency['line_number']);
    $sheet->setCellValue('D' . $row, $efficiency['style_number']);
    $sheet->setCellValue('E' . $row, 'RS.' . $efficiency['amount']);
    $sheet->setCellValue('F' . $row, $efficiency['employee']);
    $row++;
}

foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

$writer = new Xlsx($spreadsheet);
$fileName = 'efficiency_report_' . $todayDate . '.xlsx';
$fileName = str_replace(' ', '_', $fileName);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$fileName\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit();
