<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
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

    <h1 class="welcome">Welcome To Admin Dashboard</h1>


</body>
</html>