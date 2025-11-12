<?php
namespace App\Controller;

use App\Service\OcrService;
use App\Service\StorageService;

class UploadController
{
    private $ocrService;
    private $storageService;

    public function __construct(OcrService $ocrService, StorageService $storageService)
    {
        $this->ocrService = $ocrService;
        $this->storageService = $storageService;
    }

    public function uploadFile($file)
    {
        // Validate the uploaded file
        if (!$this->isValidFile($file)) {
            throw new \Exception('Invalid file type or size.');
        }

        // Store the file
        $filePath = $this->storageService->storeFile($file);

        // Process the file with OCR
        $extractedData = $this->ocrService->processFile($filePath);

        return $extractedData;
    }

    private function isValidFile($file)
    {
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];
        $maxFileSize = 2 * 1024 * 1024; // 2MB

        return in_array($file['type'], $allowedMimeTypes) && $file['size'] <= $maxFileSize;
    }
}