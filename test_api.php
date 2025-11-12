<?php
require_once 'ocr_config.php';

// Test the API key
$result = testOCRAPI();

echo "<h1>OCR API Test</h1>";
echo "<pre>";
print_r($result);
echo "</pre>";

if (isset($result['error'])) {
    echo "<p style='color: red;'>Error: " . $result['error'] . "</p>";
} else {
    echo "<p style='color: green;'>Success: " . $result['success'] . "</p>";
}
?>
