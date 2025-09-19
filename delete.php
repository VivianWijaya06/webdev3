<?php
include 'conn.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];

    $check = $conn->prepare("SELECT id FROM datamhs WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $stmt = $conn->prepare("DELETE FROM datamhs WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            header("Location: tampilan.php?pesan=hapus_sukses");
            exit();
        } else {
            echo "Gagal menghapus data: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Data dengan ID tersebut tidak ditemukan.";
    }

    $check->close();
} else {
    echo "ID tidak valid.";
}

$conn->close();
?>
