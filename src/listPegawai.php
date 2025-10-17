<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include 'koneksi.php';

try {
    $stmt = $pdo->query("SELECT * FROM pegawai ORDER BY id DESC");
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "isSuccess" => true,
        "message" => "Berhasil menampilkan data pegawai",
        "data" => $result
    ]);
} catch (PDOException $e) {
    echo json_encode(["isSuccess" => false, "message" => $e->getMessage()]);
}
