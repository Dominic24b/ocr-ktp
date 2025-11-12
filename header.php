<?php
if (session_status() === PHP_SESSION_NONE) session_start();
ob_start(); // Start output buffering to prevent header errors
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo htmlspecialchars($title ?? 'OCR KTP'); ?></title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Material Symbols -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  <!-- Custom CSS -->
  <style>
    .primary { background-color: #3b82f6; }
    .primary:hover { background-color: #2563eb; }
    .text-primary { color: #3b82f6; }
    .border-primary { border-color: #3b82f6; }
    .bg-primary { background-color: #3b82f6; }
    .bg-primary\/20 { background-color: rgba(59, 130, 246, 0.2); }
    .text-primary { color: #3b82f6; }
    .hover\:bg-primary\/90:hover { background-color: rgba(59, 130, 246, 0.9); }
    .hover\:bg-primary\/30:hover { background-color: rgba(59, 130, 246, 0.3); }
    .bg-card-light { background-color: #ffffff; }
    .bg-card-dark { background-color: #1f2937; }
    .border-border-light { border-color: #e5e7eb; }
    .border-border-dark { border-color: #374151; }
    .text-text-light { color: #111827; }
    .text-text-dark { color: #f9fafb; }
    .text-subtext-light { color: #6b7280; }
    .text-subtext-dark { color: #9ca3af; }
  </style>
</head>
<body class="bg-gray-50 min-h-screen">
<header class="bg-white shadow-sm border-b border-gray-200 fixed top-0 left-0 right-0 z-50">
  <div class="container mx-auto px-4 py-4">
    <div class="flex items-center justify-between">
      <div class="flex items-center space-x-3">
        <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
          <span class="material-symbols-outlined text-white text-lg">document_scanner</span>
        </div>
        <div>
          <h1 class="text-xl font-bold text-gray-900">OCR KTP</h1>
          <p class="text-xs text-gray-500">Ekstrak Data KTP Instan</p>
        </div>
      </div>
      <nav class="hidden md:flex items-center space-x-6">
        <a href="index.php" class="flex items-center space-x-2 text-gray-700 hover:text-primary transition-colors">
          <span class="material-symbols-outlined text-lg">home</span>
          <span>Beranda</span>
        </a>
        <a href="upload.php" class="flex items-center space-x-2 text-gray-700 hover:text-primary transition-colors">
          <span class="material-symbols-outlined text-lg">upload_file</span>
          <span>Unggah</span>
        </a>
        <a href="history.php" class="flex items-center space-x-2 text-gray-700 hover:text-primary transition-colors">
          <span class="material-symbols-outlined text-lg">history</span>
          <span>Riwayat</span>
        </a>
      </nav>
      <!-- Mobile menu button -->
      <button class="md:hidden p-2 rounded-md text-gray-700 hover:bg-gray-100">
        <span class="material-symbols-outlined">menu</span>
      </button>
    </div>
  </div>
</header>
<main class="min-h-screen pt-20">
