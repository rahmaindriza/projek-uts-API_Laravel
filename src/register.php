<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include 'index.php';


$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!empty($name) && !empty($email) && !empty($password)) {
    // Enkripsi password (lebih aman dari md5)
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Cek apakah email sudah terdaftar
    $check = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        echo json_encode(["isSuccess" => false, "message" => "Email sudah terdaftar!"]);
    } else {
        // Simpan user baru
        $query = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        if ($query->execute([$name, $email, $hashedPassword])) {
            echo json_encode(["isSuccess" => true, "message" => "Registrasi berhasil!"]);
        } else {
            echo json_encode(["isSuccess" => false, "message" => "Gagal mendaftarkan user!"]);
        }
    }
} else {
    echo json_encode(["isSuccess" => false, "message" => "Data tidak lengkap!"]);
}
?>
