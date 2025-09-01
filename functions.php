<?php
// Fungsi untuk menghitung total harga awal
function hitungTotalAwal($jumlah, $harga) {
    return $jumlah * $harga;
}

// Fungsi untuk menghitung diskon
function hitungDiskon($totalAwal, $statusMember) {
    if ($statusMember) {
        return $totalAwal * 0.1; // Diskon 10% untuk member
    } else {
        return 0;
    }
}

// Fungsi untuk menghitung total bayar
function hitungTotalBayar($totalAwal, $diskon) {
    return $totalAwal - $diskon;
}
?>
