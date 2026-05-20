<?php
// simpan_transaksi.php

$data = json_decode(file_get_contents("php://input"), true);

$koneksi = new mysqli("localhost", "root", "", "kasir_db");

if ($koneksi->connect_error) {
  echo json_encode(['status' => 'gagal', 'error' => $koneksi->connect_error]);
  exit();
}

$tanggal = $koneksi->real_escape_string($data['tanggal_waktu']);
$pesanan = $koneksi->real_escape_string($data['daftar_pesanan']);
$total = (int)$data['total'];

$query = "INSERT INTO transaksi (tanggal_waktu, daftar_pesanan, total)
          VALUES ('$tanggal', '$pesanan', $total)";

if ($koneksi->query($query)) {
  echo json_encode(['status' => 'sukses']);
} else {
  echo json_encode(['status' => 'gagal', 'error' => $koneksi->error]);
}
