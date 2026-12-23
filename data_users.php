<?php
include 'koneksi.php';

$query = "SELECT * FROM users ORDER BY id_user ASC";
$hasil = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Users</title>
</head>
<body style="font-family: Arial; margin: 40px;">
    <h2>Daftar Pengguna</h2>

    <a href="tambah.php">+ Tambah User</a>
    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Password</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        <?php while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $baris['id_user']; ?></td>
            <td><?php echo $baris['username']; ?></td>
            <td><?php echo $baris['password']; ?></td>
            <td><?php echo $baris['role']; ?></td>
            <td>
                <a href="edit_user.php?id=<?php echo $baris['id_user']; ?>">Edit</a> |
                <a href="hapus.php?id=<?php echo $baris['id_user']; ?>"
                   onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>