<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

include 'index.php'; // koneksi ke database via PDO ($pdo)

// Ambil path info → contoh: /deletePegawai.php/6
$path = isset($_SERVER['PATH_INFO']) ? trim($_SERVER['PATH_INFO'], '/') : null;

// Ambil ID dari path
$id = $path ? intval(basename($path)) : null;

if (!$id) {
    echo json_encode([
        "isSuccess" => false,
        "message" => "ID pegawai harus dikirim melalui URL! Contoh: /deletePegawai.php/6"
    ]);
    exit;
}

try {
    // Cek apakah data dengan ID ini ada
    $check = $pdo->prepare("SELECT id FROM pegawai WHERE id = ?");
    $check->execute([$id]);

    if ($check->rowCount() === 0) {
        echo json_encode([
            "isSuccess" => false,
            "message" => "Data pegawai dengan ID $id tidak ditemukan!"
        ]);
        exit;
    }

    // Hapus data
    $stmt = $pdo->prepare("DELETE FROM pegawai WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode([
        "isSuccess" => true,
        "message" => "Data pegawai dengan ID $id berhasil dihapus!"
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Gagal menghapus data: " . $e->getMessage()
    ]);
}
?>
