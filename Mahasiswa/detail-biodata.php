<?php
require 'koneksi-db.php';
$nim = $_GET['nim'];

$sql = "SELECT nim, nama, `jenis kelamin`, `tanggal lahir` FROM biodata WHERE nim = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("s", $nim);
$stmt->execute();
$result = $stmt->get_result();
$mahasiswa = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Biodata</title>
</head>
<body>
    <h1>Detail Mahasiswa</h1>
    <?php if ($mahasiswa): ?>
    <p><strong>NIM:</strong> <?= htmlspecialchars($mahasiswa['nim']); ?></p>
    <p><strong>Nama:</strong> <?= htmlspecialchars($mahasiswa['nama']); ?></p>
    <p><strong>Jenis Kelamin:</strong> <?= htmlspecialchars($mahasiswa['jenis kelamin']); ?></p>
    <p><strong>Tanggal Lahir:</strong> <?= htmlspecialchars($mahasiswa['tanggal lahir']); ?></p>
    <?php else: ?>
    <p>Data tidak ditemukan.</p>
    <?php endif; ?>
    <br>
    <a href="list-biodata.php">Kembali ke Daftar</a>
</body>
</html>