<?php
require 'koneksi-db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Biodata Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2em;
            background-color: #f9f9f9;
        }
        h1 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
        thead th {
            background-color: #007bff;
            color: white;
        }
        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tbody tr:hover {
            background-color: #e9ecef; 
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .btn-tambah {
            display: inline-block;
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <p><a href="biodata.php" class="btn-tambah">+ Tambah Biodata Baru</a></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query untuk mengambil data dari tabel 'biodata'
            $sql = "SELECT nim, nama FROM biodata ORDER BY nim ASC";
            $result = $koneksi->query($sql);
            if ($result->num_rows > 0) {
                $no = 1;
                // Loop untuk menampilkan setiap baris data di dalam tabel
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . htmlspecialchars($row['nim']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                    echo "<td>
                            <a href='detail-biodata.php?nim=" . $row['nim'] . "'>Detail</a> |
                            <a href='edit-biodata.php?nim=" . $row['nim'] . "'>Edit</a> |
                            <a href='hapus-biodata.php?nim=" . $row['nim'] . "' onclick='return confirm(\"Yakin hapus?\");'>Hapus</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>Belum ada data. Silakan tambah data baru.</td></tr>";
            }
            $koneksi->close();
            ?>
        </tbody>
    </table>
</body>
</html>