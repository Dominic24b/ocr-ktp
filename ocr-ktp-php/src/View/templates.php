<?php
function renderHeader($title) {
    echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <link rel='stylesheet' href='/assets/css/styles.css'>
    <title>" . htmlspecialchars($title) . "</title>
</head>
<body>
    <header>
        <h1>" . htmlspecialchars($title) . "</h1>
    </header>
    <main>";
}

function renderFooter() {
    echo "    </main>
    <footer>
        <p>&copy; " . date('Y') . " OCR KTP Project</p>
    </footer>
</body>
</html>";
}

function renderError($message) {
    echo "<div class='error'>" . htmlspecialchars($message) . "</div>";
}

function renderSuccess($message) {
    echo "<div class='success'>" . htmlspecialchars($message) . "</div>";
}

function renderUploadForm() {
    echo "<form method='post' enctype='multipart/form-data' class='upload-form'>
        <label for='ktp'>Pilih gambar atau PDF:</label>
        <input type='file' name='ktp' accept='image/*,application/pdf' required>
        <button type='submit'>Unggah & Proses</button>
    </form>";
}

function renderResults($data) {
    echo "<div class='results'>
        <h2>Hasil OCR</h2>
        <p><strong>Nama:</strong> " . htmlspecialchars($data['nama']) . "</p>
        <p><strong>NIK:</strong> " . htmlspecialchars($data['nik']) . "</p>
        <p><strong>File:</strong> " . htmlspecialchars($data['file']) . "</p>
        <p><strong>Waktu Pindai:</strong> " . htmlspecialchars($data['scanned_at']) . "</p>
        <h3>Teks Mentah:</h3>
        <pre>" . htmlspecialchars($data['raw_text']) . "</pre>
    </div>";
}
?>