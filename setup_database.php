<?php
// setup_database.php - Run this first to create database and table

$koneksi = new mysqli("localhost", "root", "");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS kasir_db";
if ($koneksi->query($sql) === TRUE) {
    echo "Database 'kasir_db' berhasil dibuat atau sudah ada<br>";
} else {
    die("Error creating database: " . $koneksi->error);
}

// Select database
$koneksi->select_db("kasir_db");

// Create table
$sql = "CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal_waktu DATETIME NOT NULL,
    daftar_pesanan TEXT NOT NULL,
    total INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($koneksi->query($sql) === TRUE) {
    echo "Tabel 'transaksi' berhasil dibuat atau sudah ada<br>";
    echo "<br><strong>Setup selesai! Silakan kembali ke halaman kasir.</strong>";
} else {
    echo "Error creating table: " . $koneksi->error;
}

$koneksi->close();
