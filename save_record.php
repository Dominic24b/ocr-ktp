<?php
session_start();

// Enhanced validation for all KTP fields
$nik = isset($_POST['nik']) ? trim($_POST['nik']) : '';
$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$ttl = isset($_POST['ttl']) ? trim($_POST['ttl']) : '';
$alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';
$gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
$agama = isset($_POST['agama']) ? trim($_POST['agama']) : '';
$status = isset($_POST['status']) ? trim($_POST['status']) : '';
$pekerjaan = isset($_POST['pekerjaan']) ? trim($_POST['pekerjaan']) : '';
$kewarganegaraan = isset($_POST['kewarganegaraan']) ? trim($_POST['kewarganegaraan']) : '';
$berlaku_hingga = isset($_POST['berlaku_hingga']) ? trim($_POST['berlaku_hingga']) : '';
$file = isset($_POST['file']) ? trim($_POST['file']) : '';

if ($nik === '' && $file === '') {
    // nothing to save
    header('Location: results.php');
    exit;
}

$dataDir = __DIR__ . '/data';
if (!is_dir($dataDir)) mkdir($dataDir, 0755, true);
$filePath = $dataDir . '/records.json';
$all = [];
if (file_exists($filePath)) {
    $json = @file_get_contents($filePath);
    $all = json_decode($json, true) ?: [];
}

$record = [
    '_id' => bin2hex(random_bytes(8)),
    'nik' => $nik,
    'nama' => $nama,
    'ttl' => $ttl,
    'alamat' => $alamat,
    'jenis_kelamin' => $gender,
    'agama' => $agama,
    'status_perkawinan' => $status,
    'pekerjaan' => $pekerjaan,
    'kewarganegaraan' => $kewarganegaraan,
    'berlaku_hingga' => $berlaku_hingga,
    'file' => $file,
    'scanned_at' => date('c')
];

$all[] = $record;
file_put_contents($filePath, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

// update session history for immediate view
$_SESSION['history'][] = $record;
unset($_SESSION['last_ocr']);

header('Location: history.php');
exit;
