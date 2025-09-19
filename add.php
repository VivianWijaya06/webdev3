<?php
include "conn.php";

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $no_mhs = $_POST['no_mhs'];
    $warna = $_POST['warna'];
    $prodi = $_POST['prodi'];
    $hobi = $_POST['hobi'];

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $folder = "img/";

    if (move_uploaded_file($tmp, $folder . $foto)) {
        $sql = "INSERT INTO datamhs (nama, no_mhs, warna, prodi, hobi, foto)
            VALUES ('$nama', '$no_mhs', '$warna', '$prodi', '$hobi', '$foto')";
         if (mysqli_query($conn, $sql)) {
            header("Location: tampilan.php?pesan=tambah_sukses"); 
        exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Upload foto gagal!";
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
    <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }

    .container {
      background: #fff;
      padding: 25px 35px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }

    label {
      font-weight: bold;
      display: block;
      margin-bottom: 6px;
      color: #444;
    }

    input[type="text"],
    input[type="file"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-bottom: 15px;
      transition: border 0.3s;
    }

    input[type="text"]:focus,
    input[type="file"]:focus {
      border-color: #4a90e2;
      outline: none;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #f2cacaff;
      border: none;
      border-radius: 8px;
      color: #000;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
    }
    
  </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Mahasiswa</h2>
        <form method="POST" enctype="multipart/form-data">
            Nama: <input type="text" name="nama" required><br><br>
            NIM: <input type="text" name="no_mhs" required><br><br>
            Warna favorit: <input type="text" name="warna" required><br><br>
            Prodi: <input type="text" name="prodi" required><br><br>
            Hobi: <input type="text" name="hobi" required><br><br>
            Foto: <input type="file" name="foto" required><br><br>
            <button type="submit" name="submit" onclick="return confirm('Anda berhasil menambahkan data baru')">Simpan</button>
        </form>
    </div>
</body>
</html>

