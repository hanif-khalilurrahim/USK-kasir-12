<?php

include 'koneksi.php';


if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $produkid = $_GET['produkid'];
    $Sql = 'DELETE FROM produk WHERE produkid=?';
    $row = $koneksi->execute_query($Sql, [$produkid]);
    
    if ($row) {
        header("location:admin_data.php");
    }
}
?>