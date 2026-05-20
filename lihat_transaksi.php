<?php
$koneksi = new mysqli("localhost", "root", "root", "kasir_db");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$result = $koneksi->query("SELECT * FROM transaksi ORDER BY id DESC");

echo "<h2>📋 Riwayat Transaksi</h2>";
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>ID</th><th>Tanggal & Waktu</th><th>Pesanan</th><th>Total</th><th>Aksi</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['tanggal_waktu']}</td>
            <td><pre>{$row['daftar_pesanan']}</pre></td>
            <td>Rp " . number_format($row['total'], 0, ',', '.') . "</td>
            <td>
              <button onclick='hapusTransaksi({$row['id']})'>Hapus</button>
            </td>
          </tr>";
}

echo "</table>";
?>
<script>
function hapusTransaksi(id) {
  if (confirm("Yakin ingin menghapus transaksi ini?")) {
    fetch('hapus_transaksi.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: id })
    })
    .then(res => res.json())
    .then(res => {
      if (res.status === 'sukses') {
        alert('Transaksi berhasil dihapus');
        location.reload();
      } else {
        alert('Gagal menghapus transaksi: ' + res.error);
      }
    });
  }
}
</script>
