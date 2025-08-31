<?php
// Data jadwal pelajaran disimpan dalam array
$jadwal = [
    ["hari" => "Senin", "mapel" => "Matematika Diskrit 2", "jam" => "07:00 - 09:00"],
    ["hari" => "Selasa", "mapel" => "Komputrer Grafik", "jam" => "08:00 - 10:00"],
    ["hari" => "Rabu", "mapel" => "Proyek 3", "jam" => "07:00 - 09:00"],
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Pelajaran</title>
</head>
<body>
    <h2>Jadwal Pelajaran Kelas 5</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Hari</th>
                <th>Mata Pelajaran</th>
                <th>Jam</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Looping untuk setiap item di dalam array $jadwal
            foreach ($jadwal as $j) {
                echo "<tr>";
                echo "<td>" . $j['hari'] . "</td>";
                echo "<td>" . $j['mapel'] . "</td>";
                echo "<td>" . $j['jam'] . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>