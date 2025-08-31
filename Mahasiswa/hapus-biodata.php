<?php
require 'koneksi-db.php';
$nim = $_GET['nim'];
$sql = "DELETE FROM biodata WHERE nim = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("s", $nim);
if ($stmt->execute()) {
    header("Location: list-biodata.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}
?>