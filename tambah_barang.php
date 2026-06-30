<!DOCTYPE html>
<html lang="en">
<head>
    <a href="dasboard_databarang.php"> <-- BACK</a>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masukkan Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }
        form {
            max-width: 600px;
            margin: 50px auto;
            background-color: #C4E1F6;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 10px;
        }
        input[type="text"],
        input[type="number"],
        textarea {
            width: 550px;
            padding:10px;
            margin-bottom: 20px;
            border: 4px solid #ced4da;
            border-radius: 10px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #091057;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #FFE3E3;
        }
    </style>
</head>
<body>
<h2>Tambah Data Baru</h2>
    <form action="tambah_aksi.php" method="POST" enctype="multipart/form-data">
        <label for="id_barang">ID Barang:</label>
        <input type="text" name="id_barang" required><br>

        <label for="namabarang">Nama Barang</label>
        <input type="text" name="namabarang" required><br>

        <label for="kategori">Kategori</label>
        <input type="text" id="kategori" name="kategori" required><br>

        <label for="harga_satuan">Harga</label>
        <input type="text" id="harga_satuan" name="harga_satuan" required><br>

        <input type="submit" value="Simpan" name="simpan">
    </form>
</body>
</html>