<?php
require 'koneksi-db.php';
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tanggal_lahir = $_POST['tanggal_lahir'];

$sql = "UPDATE biodata SET nama=?, `jenis kelamin`=?, `tanggal lahir`=? WHERE nim=?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("ssss", $nama, $jenis_kelamin, $tanggal_lahir, $nim);

if ($stmt->execute()) {
    header("Location: list-biodata.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}
?>