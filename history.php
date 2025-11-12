<?php
session_start();
$title = 'Riwayat Scan - OCR KTP';
include 'header.php';

// Load records from JSON file
$dataDir = __DIR__ . '/data';
$filePath = $dataDir . '/records.json';
$history = [];

if (file_exists($filePath)) {
    $json = @file_get_contents($filePath);
    $records = json_decode($json, true) ?: [];

    // Convert records to history format
    foreach ($records as $record) {
        $history[] = [
            'date' => date('d M Y, H:i', strtotime($record['scanned_at'])),
            'file' => $record['file'] ?: 'File Upload',
            'status' => 'Berhasil',
            'data' => $record
        ];
    }
}

// Clear session history to start fresh with only JSON records
if (isset($_SESSION['history'])) {
    unset($_SESSION['history']);
}

// Sort history by date descending (newest first)
usort($history, function($a, $b) {
    $dateA = isset($a['data']['scanned_at']) ? strtotime($a['data']['scanned_at']) : 0;
    $dateB = isset($b['data']['scanned_at']) ? strtotime($b['data']['scanned_at']) : 0;
    return $dateB - $dateA;
});
?>
<div class="max-w-6xl mx-auto">
  <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="bg-gradient-to-r from-primary to-blue-600 px-6 py-4">
      <div class="flex items-center space-x-3">
        <span class="material-symbols-outlined text-white text-2xl">history</span>
        <h2 class="text-xl font-bold text-white">Riwayat Scan KTP</h2>
      </div>
    </div>

    <div class="p-6">
      <?php if (empty($history)): ?>
        <div class="text-center py-12">
          <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-gray-400 text-3xl">history</span>
          </div>
          <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Riwayat Scan</h3>
          <p class="text-gray-600 mb-6">Anda belum melakukan scan KTP apapun. Mulai dengan mengunggah dokumen KTP pertama Anda.</p>
          <a href="upload.php" class="inline-flex items-center space-x-2 bg-primary text-white py-3 px-6 rounded-lg font-medium hover:bg-primary/90 transition-colors">
            <span class="material-symbols-outlined">upload_file</span>
            <span>Unggah KTP Pertama</span>
          </a>
        </div>
      <?php else: ?>
        <div class="mb-6">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
              <h3 class="text-lg font-semibold text-gray-900">Total <?php echo count($history); ?> Scan</h3>
              <p class="text-gray-600">Kelola dan lihat semua aktivitas pemindaian KTP</p>
            </div>
            <div class="flex items-center space-x-3">
              <div class="relative">
                <input type="text" placeholder="Cari berdasarkan nama..." class="w-full sm:w-64 pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-gray-400">search</span>
              </div>
            </div>
          </div>
        </div>

        <div class="space-y-4">
          <?php foreach ($history as $scan): ?>
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
              <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex-1 mb-4 lg:mb-0">
                  <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                      <span class="material-symbols-outlined text-primary">person</span>
                    </div>
                    <div class="flex-1 min-w-0">
                      <h3 class="text-lg font-semibold text-gray-900 truncate"><?php echo htmlspecialchars($scan['data']['nama'] ?? 'N/A'); ?></h3>
                      <p class="text-sm text-gray-600 mt-1">
                        <span class="font-medium">NIK:</span> <?php echo htmlspecialchars($scan['data']['nik'] ?? 'N/A'); ?>
                      </p>
                      <p class="text-sm text-gray-600">
                        <span class="font-medium">File:</span> <?php echo htmlspecialchars($scan['file']); ?>
                      </p>
                      <div class="flex items-center mt-2 space-x-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                          <span class="material-symbols-outlined text-xs mr-1">check_circle</span>
                          Berhasil
                        </span>
                        <span class="text-sm text-gray-500 flex items-center">
                          <span class="material-symbols-outlined text-sm mr-1">schedule</span>
                          <?php echo htmlspecialchars($scan['date']); ?>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="flex space-x-3 lg:flex-shrink-0">
                  <a href="results.php?view=<?php echo urlencode($scan['date']); ?>" class="inline-flex items-center space-x-2 bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                    <span class="material-symbols-outlined text-sm">visibility</span>
                    <span>Lihat Detail</span>
                  </a>
                  <form method="post" action="delete_record.php" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus record ini?')">
                    <input type="hidden" name="record_id" value="<?php echo htmlspecialchars($scan['data']['_id'] ?? ''); ?>">
                    <button type="submit" class="inline-flex items-center space-x-2 bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700 transition-colors">
                      <span class="material-symbols-outlined text-sm">delete</span>
                      <span>Hapus</span>
                    </button>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
