<?php
include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $namaproduk = $_POST['namaproduk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $sql = "INSERT INTO produk (namaproduk, harga, stok) VALUES (?, ?, ?)";
    $row = $koneksi->execute_query($sql, [$namaproduk, $harga, $stok]);
    header("location: admin_dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="z_index.css">
</head>
<body>
    
    <nav class="navbar">
        <a href="admin_register.php">Register</a>
        <a href="admin_data.php">Data</a>
        <a href="admin_stock.php">Stock</a>
        <a href="log_out.php">Log Out</a>
    </nav>

    <form class="produk-form" method="POST" >
        <h2>Masukkan Data Produk</h2>
        <input type="text" name="namaproduk" placeholder="namaproduk" required><br>
        <input type="decimal" name="harga" placeholder="harga" required><br>
        <input type="int" name="stok" placeholder="stok" required><br>
        <button type="submit" href="admin_dashboard.php">Kirim</button><br>
    </form>

</body>
</html>