<?php
session_start();

$title = 'Hasil OCR KTP';
include 'header.php';

$ocrData = $_SESSION['last_ocr'] ?? null;
$history = $_SESSION['history'] ?? [];

if (!$ocrData) {
    echo '<div class="bg-white rounded-lg shadow p-6">';
    echo '<h2 class="text-xl font-semibold mb-4">Tidak ada data hasil OCR.</h2>';
    echo '<p class="text-gray-600">Silakan unggah dokumen KTP terlebih dahulu.</p>';
    echo '</div>';
} else {
    echo '<div class="bg-white rounded-lg shadow p-6">';
    echo '<h2 class="text-xl font-semibold mb-4">Hasil OCR KTP</h2>';
    echo '<div class="mb-4">';
    echo '<strong>Nama:</strong> ' . htmlspecialchars($ocrData['nama']) . '<br>';
    echo '<strong>NIK:</strong> ' . htmlspecialchars($ocrData['nik']) . '<br>';
    echo '<strong>File:</strong> ' . htmlspecialchars($ocrData['file']) . '<br>';
    echo '<strong>Waktu Pindai:</strong> ' . htmlspecialchars($ocrData['scanned_at']) . '<br>';
    echo '</div>';
    
    echo '<h3 class="text-lg font-semibold mb-2">Riwayat Unggah</h3>';
    if (count($history) > 0) {
        echo '<ul class="list-disc pl-5">';
        foreach ($history as $item) {
            echo '<li>' . htmlspecialchars($item['nama']) . ' - ' . htmlspecialchars($item['nik']) . '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p class="text-gray-600">Belum ada riwayat unggah.</p>';
    }
    
    // Clear session data after displaying results
    unset($_SESSION['last_ocr']);
}

include 'footer.php';
?>