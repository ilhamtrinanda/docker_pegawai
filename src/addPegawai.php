<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include 'koneksi.php';

// Coba baca data JSON
$data = json_decode(file_get_contents("php://input"), true);

// Jika kosong, coba baca dari form (x-www-form-urlencoded)
if (!$data) {
    $data = $_POST;
}

$nama = $data['nama'] ?? '';
$jabatan = $data['jabatan'] ?? '';
$telepon = $data['telepon'] ?? '';
$alamat = $data['alamat'] ?? '';

if (!$nama) {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Nama pegawai wajib diisi'
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO pegawai (nama, jabatan, telepon, alamat) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nama, $jabatan, $telepon, $alamat]);

    echo json_encode([
        'isSuccess' => true,
        'message' => 'Data pegawai berhasil ditambahkan'
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Gagal menambahkan pegawai: ' . $e->getMessage()
    ]);
}
