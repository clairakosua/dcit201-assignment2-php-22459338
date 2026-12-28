<?php
// Name: Clair Akosua Denkyira Oduro
// Student ID: 22459338
// Question: 4

declare(strict_types=1);

require_once 'Exporters.php';

$rows = [
    ["ID" => "10000001", "Name" => "Ama Mensah", "Score" => 18],
    ["ID" => "10000002", "Name" => "Kofi Boateng", "Score" => 15],
    ["ID" => "10000003", "Name" => "Esi Owusu", "Score" => 19],
];

$exporters = [
    new CsvExporter("Lab Scores", "2026-12-28"),
    new MarkdownExporter("Lab Scores", "2026-12-28"),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo "Saved to " . saveReport($exporter, $rows, "lab-scores") . "\n\n";
}

try {
    new ReportExporter("Lab Scores", "2026-12-28");
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
