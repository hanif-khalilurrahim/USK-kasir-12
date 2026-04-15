<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$result = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] == 'admin') {
        header("Location: admin_dashboard.php");
    } elseif ($user['role'] == 'petugas') { 
        header("Location: petugas_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
} else {
    echo "Login gagal!";
}
?>