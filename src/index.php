<?php
$host = "db";
$db   = "uts_microservices_indri";      // sesuaikan dengan database yang digunakan
$user = "root";      // atau userku (kalau sudah GRANT ALL PRIVILEGES)
$pass = "root123";   // password sesuai user

try {
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$db;charset=utf8mb4", 
                   $user, $pass,
                   [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
    exit;
}
?>
