<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include 'koneksi.php';

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) $data = $_POST;

$id = $data['id'] ?? '';
$nama = $data['nama'] ?? '';
$jabatan = $data['jabatan'] ?? '';
$telepon = $data['telepon'] ?? '';
$alamat = $data['alamat'] ?? '';

if (!$id || !$nama || !$jabatan || !$telepon || !$alamat) {
    echo json_encode(["isSuccess" => false, "message" => "Semua field wajib diisi"]);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE pegawai SET nama=?, jabatan=?, telepon=?, alamat=? WHERE id=?");
    $stmt->execute([$nama, $jabatan, $telepon, $alamat, $id]);
    echo json_encode(["isSuccess" => true, "message" => "Data pegawai berhasil diperbarui"]);
} catch (PDOException $e) {
    echo json_encode(["isSuccess" => false, "message" => $e->getMessage()]);
}
