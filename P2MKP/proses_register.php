<?php
include 'database.php';

$nama     = $_POST['nama'];
$username = $_POST['username'];
$role     = $_POST['role'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// cek username
$cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
    echo "Username sudah digunakan!";
    exit;
}

$sql = "INSERT INTO users (username, password, role, nama)
        VALUES ('$username', '$password', '$role', '$nama')";

if (mysqli_query($koneksi, $sql)) {
    header("Location: login.php");
} else {
    echo "Register gagal!";
}
?>
