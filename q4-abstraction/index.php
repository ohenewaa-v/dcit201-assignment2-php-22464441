<?php
// Name: Bonsra Vanessa Ohenewaa | Student ID: 22464441 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Name' => 'Ama Mensah', 'ID' => '1001', 'Score' => 85],
    ['Name' => 'Kofi Owusu', 'ID' => '1002', 'Score' => 72],
    ['Name' => 'Esi Boateng', 'ID' => '1003', 'Score' => 91],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('Lab Scores', $date),
    new MarkdownExporter('Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows), PHP_EOL;
    echo 'Saved to: ', saveReport($exporter, $rows, 'lab-scores'), PHP_EOL, PHP_EOL;
}

try {
    new ReportExporter('Lab Scores', $date);
} catch (Error $e) {
    echo 'Rejected: ', $e->getMessage(), PHP_EOL;
}