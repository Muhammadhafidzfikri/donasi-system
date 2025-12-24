<?php
session_start();
include '../config/db.php';

// Periksa apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}
// Logout admin
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: ../login.php");
    exit();
}
$sql = "SELECT * FROM program_donasi";
$result = $conn->query($sql);

define('DASHBOARD_INCLUDED', true);


$conn->close();
?>
<?php include '../admin/header_side.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <style>
        html, body {
            height: 100%; /* Memastikan html dan body mengisi seluruh tinggi layar */
            margin: 0; /* Menghapus margin default */
            padding: 0; /* Menghapus padding default */
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-image: url("../assets/images/back_dash.png");
            background-size: cover;
            background-position: center;
        }
       
    </style>
</head>
<body>

            <?php include 'list_nominal.php'; ?>
            <?php include 'list/list_jumlah.php'; ?>
            <?php include '../create/list_program.php'; ?>


    
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id_program']; ?></td>
            <td><?= htmlspecialchars($row['nama_program']); ?></td>
            <td><?= htmlspecialchars($row['keterangan']); ?></td>
            <td><?= htmlspecialchars($row['tanggal_mulai']); ?></td>
            <td><?= htmlspecialchars($row['tanggal_selesai']); ?></td>
            <td><?= $row['is_visible'] ? 'Ya' : 'Tidak'; ?></td>
            <td>
                <form method="POST" action="../create/edit_program.php">
                    <input type="hidden" name="id_program" value="<?= $row['id_program']; ?>">
                    <button type="submit">Edit</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>


