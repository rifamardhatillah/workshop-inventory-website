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
    die("Koneksi gagal: " . $e['message']); // Menampilkan pesan error dan menghentikan eksekusi
}

// Memeriksa apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Variabel untuk pesan error
    $error = "";

    // Mengambil data dari form
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $hp = $_POST['hp'];
    $password = $_POST['password'];

    // Validasi input
    if (empty($nama)) {
        $error .= "Nama tidak boleh kosong. ";
    } elseif (!preg_match("/^[A-Za-z\s]+$/", $nama)) {
        $error .= "Nama hanya boleh terdiri dari huruf. ";
    }

    if (empty($hp)) {
        $error .= "Nomor HP tidak boleh kosong. ";
    }

    if (empty($password)) {
        $error .= "Password tidak boleh kosong. ";
    }

    // Cek apakah ada error
    if ($error) {
        echo "<script> alert('$error'); window.history.back(); </script>";
    } else {
        // Mengenkripsi password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Menyiapkan SQL untuk menyimpan data ke tabel registrasi
        $sql = "INSERT INTO registrasi (nama, email, hp, password) VALUES (:nama, :email, :hp, :password)";

        // Menyiapkan statement
        $stmt = oci_parse($conn, $sql);

        // Mengikat parameter
        oci_bind_by_name($stmt, ':nama', $nama);
        oci_bind_by_name($stmt, ':email', $email);
        oci_bind_by_name($stmt, ':hp', $hp);
        oci_bind_by_name($stmt, ':password', $hashed_password); // Menyimpan password yang telah di-hash

        // Menjalankan statement
        if (oci_execute($stmt)) {
            // Jika berhasil, redirect ke halaman Home_Page_2.php
            header("Location: login.php");
            exit(); // Pastikan untuk keluar setelah redirect
        } else {
            $e = oci_error($stmt); // Mengambil informasi error
            echo "Error saat menyimpan data: " . $e['message'];
        }

        // Menutup statement
        oci_free_statement($stmt);
    }
}

// Menutup koneksi
oci_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        * {
            margin: 0;
            box-sizing: border-box;
            padding: 0;
            font-family: "Plus Jakarta Sans", sans-serif;
        }

        .top-left {
            align-items: flex-start;
            margin-left: 30px;
            margin-top: -25px;
        }

        .logo {
            width: 170px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background: #e9e7e7;
            border-radius: 15px;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-left: 31%;
            margin-top: -80px;
            position: relative;
        }

        .login {
            width: 100%;
            max-width: 400px;
        }

        h1 {
            margin: 20px;
            text-align: center;
            font-weight: bolder;
            text-transform: uppercase;
        }

        label {
            display: block;
            font-size: 16px;
            font-weight: 600;
            margin: 5px 0;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid gray;
            border-radius: 5px;
            outline: none;
        }

        button {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            font-weight: bold;
            color: white;
            background-color: #B8001F;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }

        button:hover {
            background-color: #153f87;
        }

        .error-message {
            color: red;
            margin-top: 10px;
            text-align: center;
        }
        .form-group-inline {
            display: flex;
            justify-content: space-between;
            gap: 20px; /* Jarak antar grup */
            margin-bottom: 15px;
        }

        .inline-item {
            display: flex;
            flex-direction: column;
            width: 48%; /* Agar masing-masing item mengambil setengah ruang */
        }

        .inline-item label {
            font-weight: 600;
            margin-bottom: 5px; /* Jarak antara label dan input */
        }
    </style>
    <link rel="icon" href="image/bjm logo.png">
</head>
<body>
    <div class="top-left">
        <img src="image/bjm logo.png" alt="Logo" class="logo">
    </div>

    <div class="container">
        <div class="login">
            <h1>REGISTRASI</h1>
            <form method="POST" action="registrasi.php" enctype="multipart/form-data">
                <label>Nama</label>
                <input type="text" name="nama" maxlength="35" placeholder="Masukkan Nama Anda" required>
                
                <div class="form-group-inline">
                    <div class="inline-item">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Masukkan Email Anda" required>
                    </div>
                    <div class="inline-item">
                        <label>No Handphone</label>
                        <input type="text" name="hp" maxlength="13" placeholder="Masukkan Nomor Telepon" required>
                    </div>
                </div>
                <label>Password</label>
                <input type="password" name="password" placeholder="Password" required>

                <label>Captcha:</label>
                <img src = "halamancapcha.php" alt="gambar"/>
                
                <label>Isikan Captcha</label>
                <input type="text" name="captcha" placeholder="Masukkan Captcha" required>
                            
                <button type="submit" name="simpan">Submit</button>
            </form>
        </div>
    </div>
</body>
</html>