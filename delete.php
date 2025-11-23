<?php
require "koneksi.php";
$id = $_GET["id"];
$query = "DELETE FROM mahasiswa WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
header("location: index.php");
?>
