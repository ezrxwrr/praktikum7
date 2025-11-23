<?php
    $host ='localhost';
    $username ='root';
    $password = '';
    $dbname = 'praktikum7';
    $conn = new mysqli($host, $username, $password, $dbname);

    if(!$conn){
        die("Koneksi Gagal:". mysqli_connect_error());
    }
?>