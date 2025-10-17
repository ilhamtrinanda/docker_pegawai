<?php
$host = "db";
$db = "db_pegawai";
$user = "userku";
$pass = "passku";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=3306;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
} catch (PDOException $e) {
    die(json_encode([
        "isSuccess" => false,
        "message" => "Koneksi gagal: " . $e->getMessage(),
        "data" => null
    ]));
}
