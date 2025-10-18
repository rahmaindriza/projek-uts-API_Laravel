<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");


include 'index.php'; // koneksi PDO (pastikan $pdo ada di sini)

try {
    // --- Ambil ID dari URL path (jika ada) ---
    $request_uri = $_SERVER['REQUEST_URI'];
    $parts = explode('/', trim($request_uri, '/'));
    $lastPart = end($parts);
    $id_from_path = is_numeric($lastPart) ? $lastPart : null;

    // --- Ambil ID dari query string (jika ada) ---
    $id = isset($_GET['id']) ? $_GET['id'] : $id_from_path;

    if (!empty($id)) {
        // Ambil 1 data pegawai berdasarkan ID
        $sql = "SELECT id, name, position, phone, email, address, created_at, updated_at 
                FROM pegawai 
                WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            $response = [
                "isSuccess" => true,
                "message" => "Berhasil menampilkan data pegawai",
                "data" => $data
            ];
        } else {
            $response = [
                "isSuccess" => false,
                "message" => "Data pegawai dengan ID tersebut tidak ditemukan",
                "data" => null
            ];
        }
    } else {
        // Jika tidak ada ID, ambil semua data pegawai
        $sql = "SELECT id, name, position, phone, email, address, created_at, updated_at 
                FROM pegawai";
        $stmt = $pdo->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($rows) {
            $response = [
                "isSuccess" => true,
                "message" => "Berhasil menampilkan semua data pegawai",
                "data" => $rows
            ];
        } else {
            $response = [
                "isSuccess" => false,
                "message" => "Tidak ada data pegawai",
                "data" => []
            ];
        }
    }
} catch (PDOException $e) {
    $response = [
        "isSuccess" => false,
        "message" => "Query gagal: " . $e->getMessage(),
        "data" => null
    ];
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>
