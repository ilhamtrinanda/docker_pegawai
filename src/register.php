<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include 'koneksi.php';

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) $data = $_POST;

$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');

if (!$username || !$password) {
    echo json_encode(["isSuccess" => false, "message" => "Username dan password wajib diisi"]);
    exit;
}

try {
    $cek = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $cek->execute([$username]);
    if ($cek->rowCount() > 0) {
        echo json_encode(["isSuccess" => false, "message" => "Username sudah terdaftar"]);
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $hash]);

    echo json_encode(["isSuccess" => true, "message" => "Registrasi berhasil"]);
} catch (PDOException $e) {
    echo json_encode(["isSuccess" => false, "message" => $e->getMessage()]);
}
