<?php
include 'koneksi.php';

$id_hapus = $_GET['id'];

$query = "DELETE FROM users WHERE id_user = $id_hapus";
$eksekusi = mysqli_query($koneksi, $query);

if ($eksekusi) {
    header("Location: data_users.php");
    exit;
} else {
    echo "Data gagal dihapus!";
}
?>