<?php
session_start();
require 'koneksi.php';
$sql = "select * from produk";
$rows = $koneksi->execute_query($sql)->fetch_all(MYSQLI_ASSOC);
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

    <div>
        <table>
            <thead>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Stock</th>
            <th>action</th>
            </thead>
            <tbody>
                <?php $no=0; foreach ($rows as $row) : ?>
                    <tr>
                        <td><?=++$no?></td>
                        <td><?=$row['namaproduk']?></td>
                        <td><?=$row['harga']?></td>
                        <td><?=$row['stok']?></td>
                        <td>
                            <a href="edit.php?produkid=<?=$row['produkid']?>">Edit</a>
                            <a href="hapus.php?produkid=<?=$row['produkid']?>">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="admin_dashboard.php">Back</a>
    </div>

</body>
</html>