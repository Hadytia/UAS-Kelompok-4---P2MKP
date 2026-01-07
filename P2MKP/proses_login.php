<?php
session_start();
include 'database.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['userId']  = $user['userId'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role']     = $user['role'];
    $_SESSION['nama']     = $user['nama'];

    // update last login
    mysqli_query($koneksi, "UPDATE users SET lastLogin=NOW() WHERE userId='{$user['userId']}'");

    header("Location: index.php");
} else {
    echo "Username atau password salah!";
}
?>
