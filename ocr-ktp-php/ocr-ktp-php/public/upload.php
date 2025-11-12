<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// Tampilkan error untuk development
ini_set('display_errors', 1);
error_reporting(E_ALL);

$title = 'Unggah / Pindai - OCR KTP';
include 'header.php';

$error = null;
$debug = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['ktp'])) {
        $error = 'Form tidak mengirim file. Pastikan enctype="multipart/form-data".';
    } else {
        $file = $_FILES['ktp'];

        // Cek error upload standar
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errMap = [
                UPLOAD_ERR_INI_SIZE => 'File melebihi upload_max_filesize di php.ini.',
                UPLOAD_ERR_FORM_SIZE => 'File melebihi MAX_FILE_SIZE yang dikirim oleh form.',
                UPLOAD_ERR_PARTIAL => 'Upload terputus (partial).',
                UPLOAD_ERR_NO_FILE => 'Tidak ada file yang dipilih.',
                UPLOAD_ERR_NO_TMP_DIR => 'Folder temporary tidak tersedia di server.',
                UPLOAD_ERR_CANT_WRITE => 'Gagal menulis ke disk.',
                UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh ekstensi.',
            ];
            $error = $errMap[$file['error']] ?? 'Terjadi kesalahan saat upload: kode ' . $file['error'];
            $debug = $file;
        } else {
            // Validasi tipe file sederhana
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowed = ['image/jpeg','image/png','image/webp','application/pdf'];
            if (!in_array($mime, $allowed, true)) {
                $error = 'Tipe file tidak didukung. Gunakan JPG/PNG/WEBP atau PDF. Detected: ' . $mime;
                $debug = $file;
            } else {
                // Cek ukuran terhadap php.ini (konversi nilai mis. "2M" -> bytes)
                $toBytes = function($val) {
                    $val = trim($val);
                    $last = strtolower($val[strlen($val)-1]);
                    $num = (int)$val;
                    switch($last) {
                        case 'g': $num *= 1024;
                        case 'm': $num *= 1024;
                        case 'k': $num *= 1024;
                    }
                    return $num;
                };
                $maxUpload = $toBytes(ini_get('upload_max_filesize'));
                if ($file['size'] > $maxUpload) {
                    $error = 'File terlalu besar. Batas server: ' . ini_get('upload_max_filesize');
                    $debug = $file;
                } else {
                    // Pastikan folder uploads ada dan writable
                    $uploaddir = __DIR__ . '/../uploads';
                    if (!is_dir($uploaddir)) {
                        if (!mkdir($uploaddir, 0755, true)) {
                            $error = 'Gagal membuat folder uploads. Periksa permission.';
                        }
                    }
                    if (!$error) {
                        $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', basename($file['name']));
                        $target = $uploaddir . '/' . $safeName;
                        if (!move_uploaded_file($file['tmp_name'], $target)) {
                            $error = 'Gagal memindahkan file ke folder uploads. Periksa permission folder.';
                            $debug = $file;
                        } else {
                            // ==== Mulai: Ganti simulasi statis dengan percobaan OCR-space / fallback nama file ===
                            $apiKey = getenv('OCR_SPACE_API_KEY') ?: (defined('OCR_SPACE_API_KEY') ? OCR_SPACE_API_KEY : '');
                            $extractedText = '';

                            if ($apiKey) {
                                // Kirim file ke OCR.space
                                $curl = curl_init();
                                $cfile = curl_file_create($target);
                                curl_setopt_array($curl, [
                                    CURLOPT_URL => 'https://api.ocr.space/parse/image',
                                    CURLOPT_POST => true,
                                    CURLOPT_RETURNTRANSFER => true,
                                    CURLOPT_TIMEOUT => 60,
                                    CURLOPT_POSTFIELDS => [
                                        'apikey' => $apiKey,
                                        'isOverlayRequired' => 'false',
                                        'file' => $cfile,
                                        'language' => 'ind' // bahasa Indonesia
                                    ],
                                ]);
                                $resp = curl_exec($curl);
                                $err = curl_error($curl);
                                curl_close($curl);

                                if ($resp === false || $err) {
                                    $debug = ['curl_error' => $err, 'response' => $resp];
                                } else {
                                    $json = json_decode($resp, true);
                                    if (!empty($json['ParsedResults'][0]['ParsedText'])) {
                                        $extractedText = $json['ParsedResults'][0]['ParsedText'];
                                    } else {
                                        $debug = $json;
                                    }
                                }
                            }

                            // Jika tidak ada API atau OCR gagal, gunakan nama file sebagai fallback
                            if (empty(trim($extractedText))) {
                                // Ambil dari nama file: hapus angka/underscore/extension -> ubah ke Title Case
                                $base = pathinfo($file['name'], PATHINFO_FILENAME);
                                $candidate = preg_replace('/[_\-\.0-9]+/', ' ', $base);
                                $candidate = trim(preg_replace('/\s+/', ' ', $candidate));
                                $extractedText = strtoupper($candidate); // buat konsisten seperti data KTP
                            }

                            // Parsir teks sederhana: cari NIK (16 digit) dan nama (baris uppercase)
                            $nik = null;
                            if (preg_match('/\b(\d{16})\b/', $extractedText, $m)) {
                                $nik = $m[1];
                            }

                            $name = null;
                            $lines = preg_split('/\r\n|\n|\r/', $extractedText);
                            foreach ($lines as $ln) {
                                $ln = trim($ln);
                                // Anggap baris yang seluruhnya huruf/spasi dan panjang > 3 sebagai nama
                                if ($ln !== '' && preg_match('/^[A-Z\s\.]+$/', $ln) && strlen(str_replace('','',$ln)) > 3) {
                                    // hindari baris yang berisi kata-kata header umum
                                    $up = strtoupper($ln);
                                    if (!preg_match('/NIK|KTP|TTL|TEMPAT|PROVINSI|KABUPATEN|DESA|RT|RW|AGAMA|JENIS KELAMIN/', $up)) {
                                        $name = ucwords(strtolower($ln));
                                        break;
                                    }
                                }
                            }
                            // jika tidak ketemu nama, gunakan fallback dari filename
                            if (!$name) {
                                $name = ucwords(strtolower($candidate ?? pathinfo($file['name'], PATHINFO_FILENAME)));
                            }
                            // jika tidak ketemu nik, kosongkan
                            if (!$nik) $nik = '';

                            $ocr_data = [
                                'nama' => $name,
                                'nik' => $nik,
                                'ttl' => '', // bisa diisi dari parsing lebih lanjut jika tersedia
                                'alamat' => '',
                                'file' => $safeName,
                                'scanned_at' => date('c'),
                                'raw_text' => $extractedText
                            ];

                            // Simpan ke session dan redirect
                            $_SESSION['last_ocr'] = $ocr_data;
                            $_SESSION['history'][] = $ocr_data;
                            header('Location: results.php');
                            exit;
                            // ==== Selesai: blok OCR/fallback ===
                        }
                    }
                }
            }
        }
    }
}
?>
<div class="bg-white rounded-lg shadow p-6">
  <h2 class="text-xl font-semibold mb-4">Unggah atau pindai dokumen KTP</h2>
  <?php if ($error): ?>
    <div class="text-red-600 mb-4"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="space-y-4">
    <div>
      <label class="block text-sm font-medium text-gray-700">Pilih gambar atau PDF</label>
      <input type="file" name="ktp" accept="image/*,application/pdf" required class="mt-1">
    </div>
    <div>
      <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Unggah & Proses</button>
    </div>
  </form>
  <p class="text-sm text-gray-500 mt-4">Catatan: ini simulasi OCR. Untuk OCR nyata, integrasikan OCR API.</p>

  <?php if ($debug): ?>
    <details class="mt-4 p-3 bg-gray-50 border rounded">
      <summary class="cursor-pointer text-sm text-gray-600">Debug info (hanya untuk development)</summary>
      <pre class="text-xs"><?php echo htmlspecialchars(print_r($debug, true)); ?></pre>
    </details>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>