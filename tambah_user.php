<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
</head>
<body style="font-family: Arial; margin: 40px;">
    <h2>Tambah Pengguna Baru</h2>

    <form action="proses_tambah.php" method="POST">
        <label>Username :</label><br>
        <input type="text" name="input_username" required><br><br>

        <label>Password :</label><br>
        <input type="text" name="input_password" required><br><br>

        <label>Role :</label><br>
        <select name="input_role">
            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>
        </select><br><br>

        <button type="submit">Simpan</button>
        <a href="data_users.php">Batal</a>
    </form>
</body>
</html>