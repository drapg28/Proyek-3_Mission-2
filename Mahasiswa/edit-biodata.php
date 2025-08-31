<?php
require 'koneksi-db.php';
$nim = $_GET['nim'];
$sql = "SELECT * FROM biodata WHERE nim = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("s", $nim);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Edit Biodata</title></head>
<body>
    <h2>Edit Biodata Mahasiswa</h2>
    <form action="update-biodata.php" method="POST">
        <p>NIM: <br><input type="text" name="nim" value="<?= htmlspecialchars($data['nim']); ?>" readonly></p>
        <p>Nama: <br><input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required></p>
        <p>Jenis Kelamin: <br>
            <select name="jenis_kelamin" required>
                <option value="Laki-laki" <?= ($data['jenis kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="Perempuan" <?= ($data['jenis kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
            </select>
        </p>
        <p>Tanggal Lahir: <br><input type="date" name="tanggal_lahir" value="<?= htmlspecialchars($data['tanggal lahir']); ?>" required></p>
        <button type="submit">Update</button>
    </form>
</body>
</html>