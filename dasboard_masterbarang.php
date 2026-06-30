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
      <a class="nav-link" href="dasboard_regis.php">Registrasi</a>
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
            <form class="d-flex gap-2 align-items-center" method="GET" action="dasboard_masterbarang.php">
              <select class="form-control" id="Kolom" name="Kolom" required>
                <?php
                $kolom = isset($_GET['Kolom']) ? $_GET['Kolom'] : "";
                ?>
                <option value="id_barang" <?php if ($kolom == "id_barang") echo "selected"; ?>>ID Barang</option>
                <option value="namabarang" <?php if ($kolom == "namabarang") echo "selected"; ?>>Nama Barang</option>
                <option value="kategori" <?php if ($kolom == "kategori") echo "selected"; ?>>Kategori</option>
              </select>
              <input type="text" class="form-control" id="KataKunci" name="KataKunci" placeholder="Kata kunci.." required
              <?php if (isset($_GET['KataKunci'])) echo htmlspecialchars($_GET['KataKunci']); ?>">
              <button type="submit" class="btn btn-primary">Cari</button>
              <a href="dasboard_masterbarang.php" class="btn btn-danger">Reset</a>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Table Section -->
    <center><h3>Master Barang</h3></center>
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>No</th>
          <th>ID Barang</th>
          <th>Nama Barang</th>
          <th>Kategori</th>
          <th>Quantity</th>
          <th>Harga</th>
          <th>Aksi</th>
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

        $sql = "SELECT id_barang, namabarang, kategori, quantity, harga_satuan FROM master_barang";
        if (isset($_GET['Kolom']) && isset($_GET['KataKunci']) && $_GET['Kolom'] != "" && $_GET['KataKunci'] != "") {
          $kolom = htmlspecialchars($_GET['Kolom']);
          $kataKunci = htmlspecialchars($_GET['KataKunci']);
          $sql .= " WHERE LOWER($kolom) LIKE LOWER('%$kataKunci%')";
        }

        $stmt = oci_parse($conn, $sql);
        oci_execute($stmt);

        $no = 1; // Untuk nomor urut
        while ($row = oci_fetch_array($stmt, OCI_ASSOC)) {
          echo "<tr>
                  <td>" . htmlspecialchars($no++) . "</td>
                  <td>" . htmlspecialchars($row['ID_BARANG']) . "</td>
                  <td>" . htmlspecialchars($row['NAMABARANG']) . "</td>
                  <td>" . htmlspecialchars($row['KATEGORI']) . "</td>
                  <td>" . htmlspecialchars($row['QUANTITY']) . "</td>
                  <td>Rp " . number_format(htmlspecialchars($row['HARGA_SATUAN']), 2, ',', '.') . "</td>
                  <td>
                    <a href='edit_barang.php?id_barang=" . htmlspecialchars($row['ID_BARANG']) . "' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='hapus_barang.php?id_barang=" . htmlspecialchars($row['ID_BARANG']) . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\");'>Hapus</a>
                  </td>
                </tr>";
        }

        oci_free_statement($stmt);
        oci_close($conn);
        ?>
      </tbody>
    </table>

    <div class="text-center mb-3">
      <a href="tambah_barang.php" class="btn btn-primary">Tambah Data</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
                