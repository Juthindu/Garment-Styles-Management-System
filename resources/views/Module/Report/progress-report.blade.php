<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;


$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$todayDate = date('Y-m-d');
$sheet->setTitle('Progress_Report_' . $todayDate);

$sheet->mergeCells('A1:G1');
$sheet->setCellValue('A1', 'Working Line Progress Report');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
$sheet->getStyle('A1:G1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->mergeCells('A2:G2');
$sheet->setCellValue('A2', 'Date: ' . $todayDate);
$sheet->getStyle('A2')->getFont()->setBold(true);
$sheet->getStyle('A2:G2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('A3', 'No');
$sheet->setCellValue('B3', 'Date');
$sheet->setCellValue('C3', 'Line Number');
$sheet->setCellValue('D3', 'Style Number');
$sheet->setCellValue('E3', 'Today Quantity');
$sheet->setCellValue('F3', 'Today Efficiency');
$sheet->setCellValue('G3', 'SMV (min)');


$row = 4;
foreach ($allData as $data) {
    $sheet->setCellValue('A'.$row, $data['no']);
    $sheet->setCellValue('B'.$row, $data['date']);
    $sheet->setCellValue('C'.$row, $data['line_number']);
    $sheet->setCellValue('D'.$row, $data['style_number']);
    $sheet->setCellValue('E'.$row, $data['today_quantity']);
    $sheet->setCellValue('F'.$row, $data['today_efficiency']);
    $sheet->setCellValue('G'.$row, $data['smv']);
    $row++;
}

foreach (range('A', 'G') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

$writer = new Xlsx($spreadsheet);
$fileName = 'progress_report_' . $todayDate . '.xlsx';
$fileName = str_replace(' ', '_', $fileName);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$fileName\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit();
