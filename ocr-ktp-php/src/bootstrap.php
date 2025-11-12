<?php
require_once __DIR__ . '/Controller/UploadController.php';
require_once __DIR__ . '/Service/OcrService.php';
require_once __DIR__ . '/Service/StorageService.php';
require_once __DIR__ . '/View/templates.php';

// Autoload classes using Composer's autoload
require_once __DIR__ . '/../vendor/autoload.php';

// Load environment variables from .env file
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// Initialize application settings
session_start();
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Set up dependencies
$storageService = new StorageService();
$ocrService = new OcrService();
$uploadController = new UploadController($storageService, $ocrService);
?>