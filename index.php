<?php
// Panggil file functions.php
include "functions.php";

// Variabel data transaksi
$namaPelanggan = "Budi Santoso";
$judulBuku = "Dasar-Dasar Pemrograman Web";
$jumlahBuku = 2;
$hargaSatuan = 85000;
$statusMember = true; // true = Member, false = Bukan Member

// Proses hitung transaksi
$totalHargaAwal = hitungTotalAwal($jumlahBuku, $hargaSatuan);
$diskon = hitungDiskon($totalHargaAwal, $statusMember);
$totalBayar = hitungTotalBayar($totalHargaAwal, $diskon);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Buku Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Detail Transaksi</h2>
    <p><strong>Nama Pelanggan:</strong> <?= $namaPelanggan ?></p>
    <p><strong>Judul Buku:</strong> <?= $judulBuku ?></p>
    <p><strong>Jumlah Buku:</strong> <?= $jumlahBuku ?></p>
    <p><strong>Harga Satuan:</strong> Rp <?= number_format($hargaSatuan, 0, ',', '.') ?></p>
    <p><strong>Total Harga Awal:</strong> Rp <?= number_format($totalHargaAwal, 0, ',', '.') ?></p>
    <p><strong>Diskon:</strong> Rp <?= number_format($diskon, 0, ',', '.') ?></p>
    <p><strong>Total Bayar:</strong> Rp <?= number_format($totalBayar, 0, ',', '.') ?></p>
</body>
</html>
