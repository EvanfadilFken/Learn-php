<?php
    include 'koneksi.php';
    $hasil = mysqli_query($koneksi, "SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pengguna Sistem RPL</title>
    <style>
        table { border-collapse: collapse; width: 50%; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #1a237e; color: white; }
    </style>
</head>
<body>
    <h2>Daftar User</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        <?php while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td> <?php echo $baris['id_user']; ?> </td>
            <td> <?php echo $baris['username']; ?> </td>
            <td> <?php echo $baris['role']; ?> </td>
            <td>
                <a href="hapus.php?id=<?php echo $baris['id_user']; ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
