<?php
// Konfigurasi OCR (isi API key jika ingin gunakan OCR.space).
// Untuk keamanan lebih baik gunakan environment variable OCR_SPACE_API_KEY
if (!defined('OCR_SPACE_API_KEY')) {
    define('OCR_SPACE_API_KEY', 'K87984682188957'); // API key Anda
}

// Debug function to test API key
function testOCRAPI() {
    $apiKey = defined('OCR_SPACE_API_KEY') ? OCR_SPACE_API_KEY : '';
    if (empty($apiKey)) {
        return ['error' => 'No API key configured'];
    }

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://api.ocr.space/parse/image',
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_POSTFIELDS => [
            'apikey' => $apiKey,
            'url' => 'https://via.placeholder.com/300x200.png?text=Test', // Test image
            'language' => 'ind',
            'isOverlayRequired' => false
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        return ['error' => 'Curl error: ' . $err];
    }

    $result = json_decode($response, true);
    if (isset($result['IsErroredOnProcessing']) && $result['IsErroredOnProcessing']) {
        return ['error' => 'API Error: ' . ($result['ErrorMessage'] ?? 'Unknown error')];
    }

    return ['success' => 'API key is valid', 'response' => $result];
}
