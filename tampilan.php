<?php
include 'conn.php';
$sql = "SELECT * FROM datamhs";
$result = mysqli_query($conn, $sql);    
$mahasiswa = [];
if ($result) {
    $mahasiswa = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <style>
        h1 {
            text-align: center;
            color: #f59191ff;
            font-family: Arial, sans-serif;
            border-color: pink;
            
        }
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #f2cacaff;
        }
    </style>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <button><a href="add.php" class="btn">+ Tambah Data</a></button>
    <?php if (count($mahasiswa) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Warna favorit</th>
                    <th>Prodi</th>
                    <th>Hobi</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;?>
                <?php foreach ($mahasiswa as $row): ?>
                    <tr>
                        <td><?= $i; ?></td>
                        <td><?= $row["nama"]; ?></td>
                        <td><?= $row["no_mhs"]; ?></td>
                        <td><?= $row["warna"]; ?></td>
                        <td><?= $row["prodi"]; ?></td>
                        <td><?= $row["hobi"]; ?></td>
                        <td><img src="img/<?php echo $row["foto"] ?>" width="80"></td>
                        <td><a href="edit.php?id=<?=$row['id']?>">Edit</a> |
                        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Apakah kamu yakin ingin menghapusnya?')">Delete</a></td>
                    </tr>
                    <?php $i++; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Tidak ada data mahasiswa.</p>
    <?php endif; ?>
</body>
</html>
