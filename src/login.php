<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include 'index.php';


$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!empty($email) && !empty($password)) {
    // Ambil user berdasarkan email
    $query = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $query->execute([$email]);

    if ($query->rowCount() > 0) {
        $user = $query->fetch(PDO::FETCH_ASSOC);

        // Verifikasi password (cocok dengan yang di-hash di register.php)
        if (password_verify($password, $user['password'])) {
            echo json_encode([
                "isSuccess" => true,
                "message" => "Login berhasil!",
                "user" => [
                    "id" => $user['id'],
                    "name" => $user['name'],
                    "email" => $user['email'],
                    "created_at" => $user['created_at']
                ]
            ]);
        } else {
            echo json_encode([
                "isSuccess" => false,
                "message" => "Password salah!"
            ]);
        }
    } else {
        echo json_encode([
            "isSuccess" => false,
            "message" => "Email tidak ditemukan!"
        ]);
    }

} else {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Email dan password harus diisi!"
    ]);
}
?>
