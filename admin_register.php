<?php
session_start();

include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "INSERT INTO admin (username, password, role) VALUES (?, ?, ?)";
    $row = $koneksi->execute_query($sql, [$username, $password, $role]);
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

    <form class="akun-form" method="post">
    <h1>Create Account</h1>
        <div>
            <input type="text" name="username" id="username" placeholder="username">
        </div>
        <div>
            <input type="password" name="password" id="password" placeholder="password">
        </div>
        <div>
            <select name="role" id="role">
                <option values=""></option>
                <option values="admin">Admin</option>
                <option values="petugas">petugas</option>
            </select>
        </div>
        <button type="submit">Enter</button><br>
        <div>
            <a href="admin_dashboard.php">Back</a>
        </div>
    </form>


</body>
</html>