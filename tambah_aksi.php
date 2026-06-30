<?php
// Koneksi ke database Oracle
$host = 'localhost';
$port = '1521';
$sid = 'XE';
$username = 'c##azkia';
$password = 'azkia';

$conn = oci_connect($username, $password, "//{$host}:{$port}/{$sid}");

if (!$conn) {
    $e = oci_error();
    die("Koneksi gagal: " . $e['message']);
}

// Memeriksa apakah form disubmit
if (isset($_POST['simpan'])) {
    $id_barang = $_POST['id_barang'];
    $namabarang = $_POST['namabarang'];
    $kategori = $_POST['kategori'];
    $harga_satuan = (float)$_POST['harga_satuan'];
    $quantity = 0; // Set quantity awal ke 0

    // Query untuk menyimpan data ke database
    $sql_insert = "INSERT INTO c##azkia.master_barang (ID_BARANG, NAMABARANG, KATEGORI, HARGA_SATUAN) 
                   VALUES (:id_barang, :namabarang, :kategori, :harga_satuan)";
    
    $stmt_insert = oci_parse($conn, $sql_insert);
    oci_bind_by_name($stmt_insert, ':id_barang', $id_barang);
    oci_bind_by_name($stmt_insert, ':namabarang', $namabarang);
    oci_bind_by_name($stmt_insert, ':kategori', $kategori);
    oci_bind_by_name($stmt_insert, ':harga_satuan', $harga_satuan);

    // Eksekusi query
    if (oci_execute($stmt_insert)) {
        // Redirect atau memberikan pesan sukses
        header("Location: dasboard_masterbarang.php");
        exit; // Pastikan untuk memanggil exit setelah header
    } else {
        $e = oci_error($stmt_insert);
        echo "Error: " . $e['message'];
    }

    // Bebaskan sumber daya
    oci_free_statement($stmt_insert);
}

// Tutup koneksi
oci_close($conn);
?>