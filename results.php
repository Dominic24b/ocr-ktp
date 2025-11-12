<?php
session_start();
$title = 'Hasil OCR - OCR KTP';
include 'header.php';

// Get last OCR result from session or view specific record
$ocr = null;
$view_date = isset($_GET['view']) ? $_GET['view'] : null;

if ($view_date) {
    // Load from saved records
    $dataDir = __DIR__ . '/data';
    $filePath = $dataDir . '/records.json';
    if (file_exists($filePath)) {
        $json = @file_get_contents($filePath);
        $records = json_decode($json, true) ?: [];
        foreach ($records as $record) {
            $record_date = date('d M Y, H:i', strtotime($record['scanned_at']));
            if ($record_date === $view_date) {
                $ocr = [
                    'nik' => $record['nik'],
                    'nama' => $record['nama'],
                    'ttl' => $record['ttl'],
                    'alamat' => $record['alamat'],
                    'jenis_kelamin' => $record['jenis_kelamin'],
                    'agama' => $record['agama'],
                    'status' => $record['status_perkawinan'],
                    'pekerjaan' => $record['pekerjaan'],
                    'kewarganegaraan' => $record['kewarganegaraan'],
                    'berlaku_hingga' => $record['berlaku_hingga'],
                    'file' => $record['file'],
                    'raw_text' => 'Data tersimpan dari scan sebelumnya'
                ];
                break;
            }
        }
    }
} else {
    // Get last OCR result from session
    $ocr = $_SESSION['last_ocr'] ?? null;
}

if (!$ocr) {
    echo '<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200 text-center">
      <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <span class="material-symbols-outlined text-gray-400 text-3xl">image_not_supported</span>
      </div>
      <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Hasil OCR</h3>
      <p class="text-gray-600 mb-6">Belum ada hasil ekstraksi data KTP. Silakan unggah gambar KTP terlebih dahulu.</p>
      <a href="upload.php" class="inline-flex items-center space-x-2 bg-primary text-white py-3 px-6 rounded-lg font-medium hover:bg-primary/90 transition-colors">
        <span class="material-symbols-outlined">upload_file</span>
        <span>Unggah KTP</span>
      </a>
    </div>';
    include 'footer.php';
    exit;
}
?>
<div class="max-w-6xl mx-auto">
  <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="bg-gradient-to-r from-primary to-blue-600 px-6 py-4">
      <div class="flex items-center space-x-3">
        <span class="material-symbols-outlined text-white text-2xl">check_circle</span>
        <h2 class="text-xl font-bold text-white">Hasil Ekstraksi Data KTP</h2>
      </div>
    </div>

    <?php if (!empty($ocr['api_error'])): ?>
      <div class="mx-6 mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
        <div class="flex items-center">
          <span class="material-symbols-outlined text-yellow-500 mr-2">warning</span>
          <span class="text-yellow-800 font-medium">OCR API Error</span>
        </div>
        <p class="text-yellow-700 mt-1">Menggunakan fallback extraction. Pesan: <?php echo htmlspecialchars($ocr['api_error']); ?></p>
        <?php if (!empty($ocr['debug'])): ?>
          <details class="mt-2">
            <summary class="cursor-pointer text-sm text-yellow-600">Debug Info</summary>
            <pre class="text-xs bg-yellow-100 p-2 rounded mt-1"><?php echo htmlspecialchars(print_r($ocr['debug'], true)); ?></pre>
          </details>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="p-6">
      <form action="save_record.php" method="post" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Image and Raw Text Section -->
        <div class="space-y-6">
          <?php if (!empty($ocr['file']) && file_exists(__DIR__ . '/uploads/' . $ocr['file'])): ?>
            <div class="bg-gray-50 rounded-lg p-4">
              <h3 class="font-semibold text-gray-900 mb-3 flex items-center">
                <span class="material-symbols-outlined text-gray-600 mr-2">image</span>
                Gambar KTP
              </h3>
              <div class="relative">
                <img src="<?php echo 'uploads/' . rawurlencode($ocr['file']); ?>" class="w-full rounded-lg border border-gray-200 shadow-sm" alt="KTP Preview">
                <div class="absolute top-2 right-2 bg-green-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                  ✓ Diproses
                </div>
              </div>
            </div>
          <?php endif; ?>

          <div class="bg-gray-50 rounded-lg p-4">
            <h3 class="font-semibold text-gray-900 mb-3 flex items-center">
              <span class="material-symbols-outlined text-gray-600 mr-2">text_fields</span>
              Teks Lengkap (Hasil OCR)
            </h3>
            <textarea class="w-full h-40 p-3 border border-gray-200 rounded-lg text-sm font-mono bg-white resize-none" readonly><?php echo htmlspecialchars($ocr['raw_text'] ?? ''); ?></textarea>
          </div>
        </div>

        <!-- Form Fields Section -->
        <div class="space-y-4">
          <input type="hidden" name="file" value="<?php echo htmlspecialchars($ocr['file'] ?? ''); ?>">

          <div class="bg-gray-50 rounded-lg p-4">
            <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
              <span class="material-symbols-outlined text-gray-600 mr-2">person</span>
              Data yang Diekstrak
            </h3>

            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">NIK (Nomor Induk Kependudukan)</label>
                <input name="nik" value="<?php echo htmlspecialchars($ocr['nik'] ?? ''); ?>" class="w-full p-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input name="nama" value="<?php echo htmlspecialchars($ocr['nama'] ?? ''); ?>" class="w-full p-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tempat/Tgl Lahir</label>
                <input name="ttl" value="<?php echo htmlspecialchars($ocr['ttl'] ?? ''); ?>" class="w-full p-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea name="alamat" class="w-full p-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent resize-none" rows="3"><?php echo htmlspecialchars($ocr['alamat'] ?? ''); ?></textarea>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin</label>
                <div class="flex gap-6">
                  <label class="flex items-center">
                    <input type="radio" name="gender" value="LAKI-LAKI" <?php echo (isset($ocr['jenis_kelamin']) && strtoupper($ocr['jenis_kelamin']) === 'LAKI-LAKI') ? 'checked' : ''; ?> class="mr-2 text-primary focus:ring-primary">
                    <span class="text-gray-700">Laki-laki</span>
                  </label>
                  <label class="flex items-center">
                    <input type="radio" name="gender" value="PEREMPUAN" <?php echo (isset($ocr['jenis_kelamin']) && strtoupper($ocr['jenis_kelamin']) === 'PEREMPUAN') ? 'checked' : ''; ?> class="mr-2 text-primary focus:ring-primary">
                    <span class="text-gray-700">Perempuan</span>
                  </label>
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Agama</label>
                  <input name="agama" value="<?php echo htmlspecialchars($ocr['agama'] ?? ''); ?>" class="w-full p-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Status Perkawinan</label>
                  <input name="status" value="<?php echo htmlspecialchars($ocr['status'] ?? ''); ?>" class="w-full p-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" />
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan</label>
                  <input name="pekerjaan" value="<?php echo htmlspecialchars($ocr['pekerjaan'] ?? ''); ?>" class="w-full p-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Kewarganegaraan</label>
                  <input name="kewarganegaraan" value="<?php echo htmlspecialchars($ocr['kewarganegaraan'] ?? ''); ?>" class="w-full p-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" />
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Berlaku Hingga</label>
                <input name="berlaku_hingga" value="<?php echo htmlspecialchars($ocr['berlaku_hingga'] ?? ''); ?>" class="w-full p-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" />
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex flex-col sm:flex-row gap-3 pt-4">
            <button type="submit" class="flex-1 bg-primary text-white py-3 px-6 rounded-lg font-medium hover:bg-primary/90 transition-colors flex items-center justify-center space-x-2">
              <span class="material-symbols-outlined">save</span>
              <span>Simpan Data</span>
            </button>
            <a href="upload.php" class="flex-1 bg-gray-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-gray-700 transition-colors flex items-center justify-center space-x-2">
              <span class="material-symbols-outlined">upload_file</span>
              <span>Unggah Ulang</span>
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
