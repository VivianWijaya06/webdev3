<?php
include 'conn.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid.");
}
$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM datamhs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
    die("Data tidak ditemukan.");
}

if (isset($_POST['submit'])) {
    $nama   = trim($_POST['nama']);
    $no_mhs = trim($_POST['no_mhs']);
    $warna  = trim($_POST['warna']);
    $prodi  = trim($_POST['prodi']);
    $hobi   = trim($_POST['hobi']);

    $foto   = $_FILES['foto']['name'];
    $tmp    = $_FILES['foto']['tmp_name'];
    $folder = "img/";

    if ($foto) {
        move_uploaded_file($tmp, $folder . $foto);
    } else {
        $foto = $data['foto'];
    }

    $stmt = $conn->prepare("UPDATE datamhs SET nama = ?, no_mhs = ?, warna = ?, prodi = ?, hobi = ?, foto = ? WHERE id = ?");
    $stmt->bind_param("ssssssi", $nama, $no_mhs, $warna, $prodi, $hobi, $foto, $id);

    if ($stmt->execute()) {
        header("Location: tampilan.php");
        exit();
    } else {
        echo "Gagal mengupdate data.";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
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
      border-color: #fe9595ff;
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
        <h2>Edit Mahasiswa</h2>
        <form method="POST" enctype="multipart/form-data">
            Nama: <input type="text" name="nama" value="<?= $data['nama']; ?>"><br><br>
            NIM: <input type="text" name="no_mhs" value="<?= $data['no_mhs']; ?>"><br><br>
            Warna Favorit: <input type="text" name="warna" value="<?= $data['warna']; ?>"><br><br>
            Prodi: <input type="text" name="prodi" value="<?= $data['prodi']; ?>"><br><br>
            Hobi: <input type="text" name="hobi" value="<?= $data['hobi']; ?>"><br><br>
            Foto: <input type="file" name="foto"><br>
            <img src="img/<?= $data['foto']; ?>" width="80"><br><br>
            <button type="submit" name="submit" onclick="return confirm('Data berhasil di edit')">Done</button>
        </form>
    </div>
</body>
</html>


