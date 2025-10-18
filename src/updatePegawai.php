<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'index.php'; // koneksi PDO ($pdo)

// Ambil data dari body (x-www-form-urlencoded via PUT)
$input = file_get_contents("php://input");
parse_str($input, $_PUT); // parsing body PUT ke array $_PUT

$id       = $_PUT['id'] ?? null;
$name     = $_PUT['name'] ?? null;
$position = $_PUT['position'] ?? null;
$phone    = $_PUT['phone'] ?? null;
$email    = $_PUT['email'] ?? null;
$address  = $_PUT['address'] ?? null;

// Cek apakah semua data ada
if (!$id || !$name || !$position || !$phone || !$email || !$address) {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Data tidak lengkap! (id, name, position, phone, email, address)"
    ]);
    exit;
}

try {
    $sql = "UPDATE pegawai 
            SET name = ?, position = ?, phone = ?, email = ?, address = ? 
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $position, $phone, $email, $address, $id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode([
            "isSuccess" => true,
            "message" => "Data pegawai berhasil diperbarui"
        ]);
    } else {
        echo json_encode([
            "isSuccess" => false,
            "message" => "Data pegawai tidak ditemukan atau tidak ada perubahan"
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Query gagal: " . $e->getMessage()
    ]);
}
?>
