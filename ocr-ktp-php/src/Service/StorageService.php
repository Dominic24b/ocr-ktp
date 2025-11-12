<?php
namespace App\Service;

class StorageService
{
    private $uploadDir;

    public function __construct(string $uploadDir)
    {
        $this->uploadDir = rtrim($uploadDir, '/') . '/';
        $this->ensureUploadDirExists();
    }

    private function ensureUploadDirExists(): void
    {
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    public function saveFile(array $file): string
    {
        $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', basename($file['name']));
        $targetPath = $this->uploadDir . $safeName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $safeName;
        }

        throw new \RuntimeException('Failed to move uploaded file.');
    }
}