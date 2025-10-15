<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// $allData is passed from the controller

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$todayDate = date('Y-m-d');
$sheet->setTitle('Incentive_Report_' . $todayDate);

// Title
$sheet->mergeCells('A1:G1');
$sheet->setCellValue('A1', 'Incentive Report');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
$sheet->getStyle('A1:G1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Date info
$sheet->mergeCells('A2:G2');
$sheet->setCellValue('A2', 'Date: From ' . $from . ' To ' . $to);
$sheet->getStyle('A2')->getFont()->setBold(true);
$sheet->getStyle('A2:G2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Table headers
$sheet->setCellValue('A3', 'No');
$sheet->setCellValue('B3', 'Date');
$sheet->setCellValue('C3', 'ETF No');
$sheet->setCellValue('D3', 'Line Number');
$sheet->setCellValue('E3', 'Style Number');
$sheet->setCellValue('F3', 'Day Efficiency');
$sheet->setCellValue('G3', 'Amount');

$sheet->getStyle('A3:G3')->getFont()->setBold(true);
$sheet->getStyle('A3:G3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Data rows
$row = 4;
foreach ($allData as $data) {
    $sheet->setCellValue('A'.$row, $data['no']);
    $sheet->setCellValue('B'.$row, $data['date']);
    $sheet->setCellValue('C'.$row, $data['etf_no']);
    $sheet->setCellValue('D'.$row, $data['line_number']);
    $sheet->setCellValue('E'.$row, $data['style_number']);
    $sheet->setCellValue('F'.$row, $data['day_efficiency']);
    $sheet->setCellValue('G'.$row, $data['amount']);
    $row++;
}
$sheet->setCellValue('F'.$row, 'Total Incentive Amount');
$sheet->getStyle('F'.$row)->getFont()->setBold(true)->setSize(16);

$sheet->setCellValue('G'.$row, $totalAmount);
$sheet->getStyle('G'.$row)->getFont()->setBold(true)->setSize(16);

// Auto-size columns
foreach (range('A', 'G') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Output Excel file
$writer = new Xlsx($spreadsheet);
$fileName = 'efficiency_report_' . $todayDate . '.xlsx';
$fileName = str_replace(' ', '_', $fileName);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$fileName\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit();
