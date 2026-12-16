
<?php
include 'koneksi.php';

$query = "SELECT id_user, username, role FROM users";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Users</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }
    </style>
</head>

<body>

    <h2>Data Users</h2>

    <table>
        <tr>
            <th>ID User</th>
            <th>Username</th>
            <th>Role</th>
        </tr>

        <?php
        while ($baris = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo $baris['id_user']; ?></td>
            <td><?php echo $baris['username']; ?></td>
            <td><?php echo $baris['role']; ?></td>
        </tr>

        <?php
        }
        ?>

    </table>

</body>
</html>
