<?php
header('Content-Type: application/json');

$base_url = "https://docs.google.com/spreadsheets/d/e/2PACX-1vTTCQ6mmRbKlu9IjFEiZ9DwCXtcK_DSHiT9FqZaZD2rUun8MZd2RaHY-_h59Rn--YRqVBvvaqSRTQm3/pub?gid=1448846550&single=true&output=csv";
$sheet_url = $base_url . "&t=" . time();
$csv_data = @file_get_contents($sheet_url);

if ($csv_data === false) {
    echo json_encode(['error' => 'Database connection failed. Please check internet.']);
    exit;
}

$lines = explode("\n", trim($csv_data));
$tableData = array_map('str_getcsv', $lines);

echo json_encode(['tableData' => $tableData]);
?>