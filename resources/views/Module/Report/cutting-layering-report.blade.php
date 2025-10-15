<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$todayDate = date('Y-m-d');
$sheet->setTitle('Cutting_l_Report_' . $todayDate);

$sheet->mergeCells('A1:F1');
$sheet->setCellValue('A1', 'Cutting Layering Report');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
$sheet->getStyle('A1:F1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->mergeCells('A2:F2');
$sheet->setCellValue('A2', 'Date: ' . $todayDate);
$sheet->getStyle('A2')->getFont()->setBold(true);
$sheet->getStyle('A2:F2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('A3', 'No');
$sheet->setCellValue('B3', 'Date');
$sheet->setCellValue('C3', 'ETF No');
$sheet->setCellValue('D3', 'Cutting Quantity');
$sheet->setCellValue('E3', 'Type');
$sheet->setCellValue('F3', 'Incentive');

$sheet->getStyle('A3:F3')->getFont()->setBold(true);
$sheet->getStyle('A3:F3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$row = 4;
foreach ($allData as $data) {
    $sheet->setCellValue('A'.$row, $data['no']);
    $sheet->setCellValue('B'.$row, $data['date']);
    $sheet->setCellValue('C'.$row, $data['etf_no']);
    $sheet->setCellValue('D'.$row, $data['quantity']);
    $sheet->setCellValue('E'.$row, $data['type']);
    $sheet->setCellValue('F'.$row, $data['incentive']);
    $row++;
}

foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

$writer = new Xlsx($spreadsheet);
$fileName = 'Cutting_layering_report_' . $todayDate . '.xlsx';
$fileName = str_replace(' ', '_', $fileName);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$fileName\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit();
