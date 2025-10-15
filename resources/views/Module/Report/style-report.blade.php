<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$todayDate = date('Y-m-d');
$sheet->setTitle('Style Report ' . $todayDate);

$sheet->mergeCells('A1:F1');
$sheet->setCellValue('A1', 'Style Report');

$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
$sheet->getStyle('A1:F1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('A2', 'Style number');
$sheet->setCellValue('B2', 'Style Name');
$sheet->setCellValue('C2', 'Customer');
$sheet->setCellValue('D2', 'Target date');
$sheet->setCellValue('E2', 'Total Quantity');
$sheet->setCellValue('F2', 'Complete Quantity');

$sheet->getStyle('A2:F2')->getFont()->setBold(true);


$row = 3;
foreach ($allData as $data) {
    $sheet->setCellValue('A' . $row, $data['style_number']);
    $sheet->setCellValue('B' . $row, $data['name']);
    $sheet->setCellValue('C' . $row, $data['customer']);
    $sheet->setCellValue('D' . $row, $data['target_date']);
    $sheet->setCellValue('E' . $row, $data['total_quantity']);
    $sheet->setCellValue('F' . $row, $data['complete_quantity']);
    $row++;
}

$writer = new Xlsx($spreadsheet);
$fileName = 'style_Report_Blank_' . $todayDate . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$fileName\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
