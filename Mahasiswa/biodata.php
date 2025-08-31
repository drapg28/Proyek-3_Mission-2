<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Biodata</title>
</head>
<body>
    <h2>Masukkan Biodata Mahasiswa</h2>
    <form action="biodata-db.php" method="POST">
        <p>
            <label>NIM:</label><br>
            <input type="text" name="nim" required>
        </p>
        <p>
            <label>Nama:</label><br>
            <input type="text" name="nama" required>
        </p>
        <p>
            <label>Jenis Kelamin:</label><br>
            <select name="jenis_kelamin" required>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </p>
        <p>
            <label>Tanggal Lahir:</label><br>
            <input type="date" name="tanggal_lahir" required>
        </p>
        <p>
            <button type="submit">Simpan</button>
        </p>
    </form>
</body>
</html>