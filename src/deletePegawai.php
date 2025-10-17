<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include 'koneksi.php';

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) $data = $_POST;

$id = $data['id'] ?? '';

if (!$id) {
    echo json_encode(["isSuccess" => false, "message" => "ID pegawai wajib diisi"]);
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM pegawai WHERE id=?");
    $stmt->execute([$id]);
    echo json_encode(["isSuccess" => true, "message" => "Pegawai berhasil dihapus"]);
} catch (PDOException $e) {
    echo json_encode(["isSuccess" => false, "message" => $e->getMessage()]);
}
