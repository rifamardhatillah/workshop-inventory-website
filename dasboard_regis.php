<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BINA JAYA MOTOR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #e2e2e2;
      color: #ffffff;
    }
    .header {
      background-color: #686868;
      padding: 1rem 2rem;
      display: flex;
      align-items: center;
    }
    .header h1 {
      margin: 0;
      color: #ffffff;
      font-size: 2rem;
    }
    .header .logo img {
      width: 120px;
      height: auto;
    }
    .navbar {
      background-color: #808080;
      justify-content: center;
    }
    .nav-link {
      color: #ffffff !important;
      margin: 0 15px;
      font-size: 1.1rem;
    }
    .nav-link:hover {
      color: #adb5bd !important;
    }
    .content {
      padding: 2rem;
    }
    .table {
      background-color: #495057;
      color: #ffffff;
    }
    .table th {
      color: #ffffff;
      background-color: #343a40;
      text-align: center;
    }
    .filter-section {
      margin-bottom: 2rem;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="header">
    <div class="logo">
      <img src="image/bjm logo.png" alt="Logo">
    </div>
    <h1 class="ms-3">BINA JAYA MOTOR</h1>
  </header>

  <!-- Navigation Bar -->
  <nav class="navbar navbar-expand-lg">
    <div class="navbar-nav">
      <a class="nav-link" href="dashboard.php">Dashboard</a>
      <a class="nav-link" href="registrasi.php">Registrasi</a>
      <a class="nav-link" href="penjemputan.php">Penjemputan</a>
      <a class="nav-link" href="dasboard_masterbarang.php">Data Barang Utama</a>
      <a class="nav-link" href="data_barang_masuk.php">Data Barang Masuk</a>
      <a class="nav-link" href="data_barang_keluar.php">Data Barang Keluar</a>
      <a class="nav-link" href="mekanik.php">Mekanik</a>
    </div>
  </nav>

  <!-- Content Section -->
  <div class="container content">
    <!-- Filter Section -->
    <div class="row filter-section">
      <div class="col-12">
        <div class="panel panel-default">
          <div class="panel-heading"><b>Pencarian</b></div>
          <div class="panel-body">
            <form class="d-flex gap-2 align-items-center" method="GET" action="dasboard_regis.php">
              <select class="form-control" id="Kolom" name="Kolom" required>
                <?php
                $kolom = (isset($_GET['Kolom'])) ? $_GET['Kolom'] : "";
                ?>
                <option value="nama" <?php if ($kolom == "nama") echo "selected"; ?>>Nama</option>
                <option value="hp" <?php if ($kolom == "hp") echo "selected"; ?>>Nomor HP</option>
              </select>
              <input type="text" class="form-control" id="KataKunci" name="KataKunci" placeholder="Kata kunci.." required
                value="<?php if (isset($_GET['KataKunci'])) echo $_GET['KataKunci']; ?>">
              <button type="submit" class="btn btn-primary">Cari</button>
              <a href="dasboard_regis.php" class="btn btn-danger">Reset</a>
            </form>
          </div>
        </div>
      </div>
    </div>


    <!-- Table Section -->
    <center><h3>Data Registrasi</h3></center>
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Email</th>
          <th>Nomor HP</th>
          <th>Waktu Mendaftar</th>
        </tr>
      </thead>
      <tbody>
        <!-- PHP untuk mengisi data -->
        <?php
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

        $sql = "SELECT nama, email, hp, created_at FROM registrasi";
        if (isset($_GET['Kolom']) && isset($_GET['KataKunci']) && $_GET['Kolom'] != "" && $_GET['KataKunci'] != "") {
          $kolom = htmlspecialchars($_GET['Kolom']);
          $kataKunci = htmlspecialchars($_GET['KataKunci']);
          $sql .= " WHERE LOWER($kolom) LIKE LOWER('%$kataKunci%')";
        }

        $stmt = oci_parse($conn, $sql);
        oci_execute($stmt);

        while ($row = oci_fetch_assoc($stmt)) {
          echo "<tr>
                  <td>" . htmlspecialchars($row['NAMA']) . "</td>
                  <td>" . htmlspecialchars($row['EMAIL']) . "</td>
                  <td>" . htmlspecialchars($row['HP']) . "</td>
                  <td>" . htmlspecialchars($row['CREATED_AT']) . "</td>
                </tr>";
        }

        oci_free_statement($stmt);
        oci_close($conn);
        ?>
      </tbody>
    </table>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
