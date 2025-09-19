<?php
    $servername = "localhost";
    $username = "root";
    $password = ""; 
    $database = "mahasiswa";

    $conn = mysqli_connect($servername, $username, $password, $database);

    /*if(!$conn){
        die("Gagal terhubung dengan database: " . mysqli_connect_error());
    }
    echo "Berhasil terhubung dengan database";*/

?>