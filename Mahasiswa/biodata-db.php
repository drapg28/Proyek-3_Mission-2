<?php
require 'koneksi-db.php';

// Ambil data dari request POST
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tanggal_lahir = $_POST['tanggal_lahir'];

$sql = "INSERT INTO biodata (nim, nama, `jenis kelamin`, `tanggal lahir`) VALUES (?, ?, ?, ?)";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("ssss", $nim, $nama, $jenis_kelamin, $tanggal_lahir);

if ($stmt->execute()) {
    header("Location: list-biodata.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}
?>