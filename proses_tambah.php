<?php
include 'koneksi.php';

$user_baru = $_POST['input_username'];
$pass_baru = $_POST['input_password'];
$role_baru = $_POST['input_role'];

$query = "INSERT INTO users (username, password, role)
          VALUES ('$user_baru', '$pass_baru', '$role_baru')";

$eksekusi = mysqli_query($koneksi, $query);

if ($eksekusi) {
    header("Location: data_users.php");
    exit;
} else {
    echo "Data gagal ditambahkan!";
}
?>