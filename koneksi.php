<?php
// Mengatur informasi koneksi
$host = 'localhost'; // Ganti dengan host database Anda
$port = '1521'; // Port default Oracle
$sid = 'XE'; // Ganti dengan SID database Anda
$username = 'c##azkia'; // Ganti dengan username database Anda
$password = 'azkia'; // Ganti dengan password database Anda

// Membuat koneksi ke database Oracle
$conn = oci_connect($username, $password, "//{$host}:{$port}/{$sid}");

// Memeriksa apakah koneksi berhasil
if (!$conn) {
    $e = oci_error(); // Mengambil informasi error
    echo "Koneksi gagal: " . $e['message']; // Menampilkan pesan error
    exit; // Menghentikan eksekusi script
}

echo "Koneksi berhasil!"; // Menampilkan pesan jika koneksi berhasil

// Menutup koneksi (jika diperlukan)
oci_close($conn); // Menggunakan oci_close untuk menutup koneksi
?>