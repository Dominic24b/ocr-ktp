<?php
session_start();

// Get the record ID to delete
$record_id = isset($_POST['record_id']) ? trim($_POST['record_id']) : '';

if (empty($record_id)) {
    header('Location: history.php');
    exit;
}

// Load records from JSON file
$dataDir = __DIR__ . '/data';
$filePath = $dataDir . '/records.json';

if (file_exists($filePath)) {
    $json = @file_get_contents($filePath);
    $records = json_decode($json, true) ?: [];

    // Find and remove the record with matching ID
    $records = array_filter($records, function($record) use ($record_id) {
        return $record['_id'] !== $record_id;
    });

    // Re-index the array
    $records = array_values($records);

    // Save the updated records back to file
    file_put_contents($filePath, json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

// Redirect back to history page
header('Location: history.php');
exit;
?>
