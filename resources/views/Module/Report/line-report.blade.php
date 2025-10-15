<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$todayDate = date('Y-m-d');
$sheet->setTitle('Line Report ' . $todayDate);

$sheet->mergeCells('A1:B1');
$sheet->setCellValue('A1', 'Line Report');

$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
$sheet->getStyle('A1:B1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('A2', 'Line Number');
$sheet->setCellValue('B2', 'Number of Machines');

$sheet->getStyle('A2:B2')->getFont()->setBold(true);


$row = 3;
foreach ($allData as $data) {
    $sheet->setCellValue('A' . $row, $data['line_number']);
    $sheet->setCellValue('B' . $row, $data['number_of_machine']);
    $row++;
}

// Output file
$writer = new Xlsx($spreadsheet);
$fileName = 'Line_Report_Blank_' . $todayDate . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$fileName\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
