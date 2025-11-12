<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/ocr_config.php';
require_once __DIR__ . '/ktp_extractor.php';

// Tampilkan error untuk development (hapus/disable di production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

$title = 'Memproses OCR - OCR KTP';
include 'header.php';

$error = null;
$debug = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['ktp_file'])) {
        $error = 'Form tidak mengirim file. Pastikan enctype="multipart/form-data".';
    } else {
        $file = $_FILES['ktp_file'];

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
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowed = ['image/jpeg','image/png','image/webp','application/pdf'];
            if (!in_array($mime, $allowed, true)) {
                $error = 'Tipe file tidak didukung. Gunakan JPG/PNG/WEBP atau PDF. Detected: ' . $mime;
                $debug = $file;
            } else {
                $uploaddir = __DIR__ . '/uploads';
                if (!is_dir($uploaddir)) mkdir($uploaddir, 0755, true);

                $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', basename($file['name']));
                $target = $uploaddir . '/' . $safeName;
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    $error = 'Gagal memindahkan file ke folder uploads. Periksa permission folder.';
                    $debug = $file;
                } else {
                    // ===== Try OCR.space first =====
                    $apiKey = getenv('OCR_SPACE_API_KEY') ?: (defined('OCR_SPACE_API_KEY') ? OCR_SPACE_API_KEY : '');
                    $extractedText = '';
                    $api_error = null;

                    if ($apiKey) {
                        $curl = curl_init();
                        $cfile = curl_file_create($target);
                        curl_setopt_array($curl, [
                            CURLOPT_URL => 'https://api.ocr.space/parse/image',
                            CURLOPT_POST => true,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_TIMEOUT => 30, // Reduced timeout to 30 seconds
                            CURLOPT_CONNECTTIMEOUT => 10, // Connection timeout
                            CURLOPT_SSL_VERIFYPEER => false, // Disable SSL verification for testing
                            CURLOPT_SSL_VERIFYHOST => false,
                            CURLOPT_POSTFIELDS => [
                                'apikey' => $apiKey,
                                'isOverlayRequired' => 'false',
                                'OCREngine' => '2',
                                'scale' => 'true',
                                'detectOrientation' => 'true',
                                'language' => 'eng',
                                'file' => $cfile
                            ],
                        ]);
                        $resp = curl_exec($curl);
                        $curlErr = curl_error($curl);
                        curl_close($curl);

                        if ($resp === false || $curlErr) {
                            $api_error = 'Curl/SSL error: ' . $curlErr;
                            $debug = ['curl_error' => $curlErr, 'response' => $resp];
                        } else {
                            $json = json_decode($resp, true);
                            if (!empty($json['IsErroredOnProcessing'])) {
                                $api_error = is_array($json['ErrorMessage']) ? implode(' | ', $json['ErrorMessage']) : ($json['ErrorMessage'] ?? 'OCR API error');
                                $debug = $json;
                            } elseif (!empty($json['ParsedResults'][0]['ParsedText'])) {
                                $extractedText = $json['ParsedResults'][0]['ParsedText'];
                            } else {
                                $debug = $json;
                            }
                        }
                    } else {
                        $api_error = 'No OCR API key configured.';
                    }

                    // Debug: Log API key usage
                    if ($debug === null) {
                        $debug = ['api_key_used' => substr($apiKey, 0, 5) . '...', 'response_preview' => substr($resp ?? '', 0, 200)];
                    }

                    // ===== If OCR.space failed or returned empty, try local preprocessing + Tesseract if available =====
                    if (empty(trim($extractedText))) {
                        // Skip OCR API and use fallback directly
                        $api_error = 'OCR API timeout - using fallback extraction';
                        $debug = ['fallback_reason' => 'OCR API timeout', 'api_error' => $api_error];

                        // try Imagick preprocessing if available
                        if (extension_loaded('imagick')) {
                            try {
                                $img = new Imagick($target);
                                // convert multi-page PDF first page if needed
                                if ($img->getNumberImages() > 1) $img = $img->coalesceImages()->getImage();
                                $img->setImageColorspace(Imagick::COLORSPACE_GRAY);
                                $img->adaptiveSharpenImage(1.0, 0.5);
                                $img->contrastStretchImage(0.1, 0.9);
                                $img->resizeImage(0, 1600, Imagick::FILTER_LANCZOS, 1);
                                $pre = tempnam(sys_get_temp_dir(), 'ocr_pre_') . '.png';
                                $img->setImageFormat('png');
                                $img->writeImage($pre);
                                $img->clear();
                                $img->destroy();
                                $preprocessed = $pre;
                            } catch (Exception $e) {
                                $debug['imagick_error'] = $e->getMessage();
                                $preprocessed = $target;
                            }
                        } else {
                            $preprocessed = $target;
                        }

                        // check tesseract
                        $which = null;
                        if (strncasecmp(PHP_OS, 'WIN', 3) === 0) {
                            $which = trim(shell_exec('where tesseract 2>&1'));
                        } else {
                            $which = trim(shell_exec('which tesseract 2>&1'));
                        }
                        if (!empty($which) && stripos($which, 'tesseract') !== false) {
                            $tmpOut = tempnam(sys_get_temp_dir(), 'ocrtxt_');
                            $cmd = escapeshellcmd($which) . ' ' . escapeshellarg($preprocessed) . ' ' . escapeshellarg($tmpOut) . ' -l ind 2>&1';
                            @shell_exec($cmd);
                            $txtPath = $tmpOut . '.txt';
                            if (file_exists($txtPath)) {
                                $extractedText = file_get_contents($txtPath);
                                @unlink($txtPath);
                            }
                            @unlink($tmpOut);
                            if (isset($pre) && file_exists($pre)) @unlink($pre);
                        } else {
                            // no tesseract => leave extractedText empty (will fallback to filename later)
                            if (isset($pre) && file_exists($pre)) @unlink($pre);
                        }
                    }

                    // fallback to filename if still empty
                    if (empty(trim($extractedText))) {
                        $base = pathinfo($file['name'], PATHINFO_FILENAME);
                        $candidate = preg_replace('/[_\-\.0-9]+/', ' ', $base);
                        $candidate = trim(preg_replace('/\s+/', ' ', $candidate));
                        $extractedText = strtoupper($candidate);
                    }

                    // Enhanced KTP data extraction
                    $ktpData = extractKTPData($extractedText);

                    // prepare session result (do NOT persist yet)
                    $ocr_data = [
                        'nik' => $ktpData['nik'],
                        'nama' => $ktpData['nama'],
                        'ttl' => $ktpData['ttl'],
                        'alamat' => $ktpData['alamat'],
                        'jenis_kelamin' => $ktpData['jenis_kelamin'],
                        'agama' => $ktpData['agama'],
                        'status' => $ktpData['status'],
                        'pekerjaan' => $ktpData['pekerjaan'],
                        'kewarganegaraan' => $ktpData['kewarganegaraan'],
                        'berlaku_hingga' => $ktpData['berlaku_hingga'],
                        'file' => $safeName,
                        'scanned_at' => date('c'),
                        'raw_text' => $extractedText,
                        'api_error' => $api_error ?? null,
                        'debug' => $debug ?? null
                    ];

                    $_SESSION['last_ocr'] = $ocr_data;

                    header('Location: results.php');
                    exit;
                }
            }
        }
    }
} else {
    // Jika bukan POST, redirect ke upload
    header('Location: upload.php');
    exit;
}
?>
<div class="bg-white rounded-lg shadow p-6">
  <h2 class="text-xl font-semibold mb-4">Memproses OCR...</h2>
  <p>Sedang memproses gambar KTP Anda. Mohon tunggu...</p>
  <div class="mt-4">
    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary mx-auto"></div>
  </div>
</div>
<?php include 'footer.php'; ?>
