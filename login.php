<?php
// Mengatur informasi koneksi
$host = 'localhost'; // Ganti dengan host database Anda
$port = '1521'; // Port default Oracle
$sid = 'XE'; // Ganti dengan SID database Anda
$username = 'c##azkia'; // Ganti dengan username database Anda
$password = 'azkia'; // Ganti dengan password database Anda

session_start(); // Mulai session

// Membuat koneksi ke database Oracle
$conn = oci_connect($username, $password, "//{$host}:{$port}/{$sid}");

// Memeriksa apakah koneksi berhasil
if (!$conn) {
    $e = oci_error(); // Mengambil informasi error
    die("Koneksi gagal: " . $e['message']); // Menampilkan pesan error dan menghentikan eksekusi
}

// Memeriksa apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil data dari form
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Menyiapkan SQL untuk mengambil data pengguna
    $sql = "SELECT * FROM registrasi WHERE email = :email";

    // Menyiapkan statement
    $stmt = oci_parse($conn, $sql);

    // Mengikat parameter
    oci_bind_by_name($stmt, ':email', $email);

    // Menjalankan statement
    oci_execute($stmt);

    // Mengambil hasil
    $user = oci_fetch_assoc($stmt);

    // Memeriksa apakah pengguna ditemukan
    if ($user) {
        // Memverifikasi password
        if (password_verify($password, $user['PASSWORD'])) {
            // Jika berhasil, simpan informasi pengguna ke session
            $_SESSION['user'] = $user;
            header("Location: Home_page_2.php"); // Redirect ke halaman setelah login
            exit();
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Email tidak terdaftar!');</script>";
    }

    // Menutup statement
    oci_free_statement($stmt);
}

// Menutup koneksi
oci_close($conn);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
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

        .container_user {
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
            margin-top: 50px;
            position: relative;
        }

        .login_user {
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

       
        .backbutton {
            background-color: #B8001F;
            display: inline-flex; /* Ubah menjadi inline-flex agar tombol menyesuaikan ukuran konten */
            align-items: center; /* Pastikan konten sejajar vertikal */
            text-decoration: none;
            color: #ffffff;
            border: 1px solid #fff;
            padding: 10px 20px; /* Kurangi padding agar lebih proporsional */
            font-size: 13px;
            cursor: pointer;
            border-radius: 20px;
            margin-top: -70px;
            margin-left: 60px;
            width: auto; /* Pastikan lebar otomatis mengikuti konten */
            max-width: fit-content; /* Tambahan agar tidak terlalu panjang */
        }

        .backbutton img {
            width: 20px;
            height: 20px;
            margin-right: 8px; /* Beri jarak antara ikon dan teks */
        }

        .backbutton a {
            font-size: 15px;
            font-weight: bold;
            text-decoration: none;
            color: #ffffff;
            line-height: 1; /* Pastikan teks tidak terlalu besar */
        }

        .backbutton:hover{
            background:#153f87;
            transition: 0.5s;
        }
        .akun {
            text-align:center;
            margin-top:8px;
        }
        .akun p{
            font-weight:bold;
        }
    </style>
    <link rel="icon" href="image/bjm logo.png">
</head>
<body>
    <div class="top-left">
        <img src="image/bjm logo.png" alt="Logo" class="logo">
    </div>
    <div class="backbutton">
        <img src="image/back.png" alt="">
        <a href="Home_Page_1.php">Back</a>
    </div>

    <div class="container_user">
        <div class="login_user">
            <h1>LOGIN</h1>
            <form method="POST" action="login.php"> 
                <label>Email</label>
                <input type="text" name="email" placeholder="Masukkan Email Anda" required>
                
                <label>Password</label>
                <input type="password" name="password" placeholder="Password" required>
                
                <button type="submit" name="simpan">Submit</button>
                
                <div class="akun">
                    <p>Belum punya akun?
                        <a href="registrasi.php">Registrasi disini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>