<?php
// simpan_transaksi.php - Fixed version

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(['status' => 'gagal', 'error' => 'Data tidak valid']);
    exit();
}

$koneksi = new mysqli("localhost", "root", "", "kasir_db");

if ($koneksi->connect_error) {
    echo json_encode(['status' => 'gagal', 'error' => $koneksi->connect_error]);
    exit();
}

$tanggal = $koneksi->real_escape_string($data['tanggal_waktu'] ?? '');
$pesanan = $koneksi->real_escape_string($data['daftar_pesanan'] ?? '');
$total = (int)($data['total'] ?? 0);

if (empty($tanggal) || empty($pesanan) || $total <= 0) {
    echo json_encode(['status' => 'gagal', 'error' => 'Data tidak lengkap']);
    exit();
}

$query = "INSERT INTO transaksi (tanggal_waktu, daftar_pesanan, total)
          VALUES ('$tanggal', '$pesanan', $total)";

if ($koneksi->query($query)) {
    echo json_encode(['status' => 'sukses', 'id' => $koneksi->insert_id]);
} else {
    echo json_encode(['status' => 'gagal', 'error' => $koneksi->error]);
}

$koneksi->close();
?>
