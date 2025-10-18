<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include 'index.php'; // koneksi $pdo


$name     = $_POST['name'] ?? '';
$position = $_POST['position'] ?? '';
$phone    = $_POST['phone'] ?? '';
$email    = $_POST['email'] ?? '';
$address  = $_POST['address'] ?? '';

if ($name && $position && $phone && $email && $address) {
    $stmt = $pdo->prepare("INSERT INTO pegawai (name, position, phone, email, address) 
                           VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$name, $position, $phone, $email, $address])) {
        echo json_encode([
            "isSuccess" => true,
            "message"   => "Pegawai berhasil ditambahkan"
        ]);
    } else {
        echo json_encode([
            "isSuccess" => false,
            "message"   => "Gagal menambahkan pegawai"
        ]);
    }
} else {
    echo json_encode([
        "isSuccess" => false,
        "message"   => "Data tidak lengkap! Pastikan semua field terisi (name, position, phone, email, address)"
    ]);
}
?>
