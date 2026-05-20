<?php
// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "kasir_db");

// Cek koneksi
if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data transaksi terakhir
$sql = "SELECT * FROM transaksi ORDER BY id DESC LIMIT 1";
$result = $koneksi->query($sql);
$transaksi = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Transaksi</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    .card {
      border: 1px solid #ddd;
      padding: 16px;
      max-width: 500px;
      margin: auto;
      border-radius: 8px;
      background: #f9f9f9;
    }
    h2 { text-align: center; }
  </style>
</head>
<body>
  <div class="card">
    <h2>✅ Transaksi Berhasil</h2>
    <?php if ($transaksi): ?>
      <p><strong>Tanggal & Waktu:</strong> <?= $transaksi['tanggal_waktu'] ?></p>
      <p><strong>Daftar Pesanan:</strong><br>
        <pre><?= $transaksi['daftar_pesanan'] ?></pre>
      </p>
      <p><strong>Total Bayar:</strong> Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></p>
    <?php else: ?>
      <p>Transaksi tidak ditemukan.</p>
    <?php endif; ?>
    <br>
    <a href="index.html">← Kembali ke Kasir</a>
  </div>
</body>
</html>
