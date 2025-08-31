<?php
// Data produk disimpan dalam variabel
$kode_produk = "BRG001";
$nama_produk = "Keyboard Mekanikal";
$stok = 25;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Produk</title>
</head>
<body>
    <h2>Informasi Produk</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <td><strong>Kode Produk</strong></td>
            <td><?php echo $kode_produk; ?></td>
        </tr>
        <tr>
            <td><strong>Nama Produk</strong></td>
            <td><?php echo $nama_produk; ?></td>
        </tr>
        <tr>
            <td><strong>Sisa Stok</strong></td>
            <td><?php echo $stok; ?> unit</td>
        </tr>
    </table>
</body>
</html>