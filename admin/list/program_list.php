<?php
include '../config/db.php';

// Periksa apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}
// Ambil data total program donasi
$sql_programs = "SELECT COUNT(*) AS total_program FROM program_donasi";
$result_programs = $conn->query($sql_programs);
$total_program = $result_programs->fetch_assoc()['total_program'];

// Ambil daftar program donasi
$sql_program_list = "SELECT id_program, nama_program, tanggal_dibuat FROM program_donasi ORDER BY tanggal_dibuat DESC";
$program_list = $conn->query($sql_program_list);

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Program Donasi</title>
</head>
<body>
    <h1>Daftar Program Donasi</h1>
    <p>Total program donasi dibuat: <strong><?= $total_program; ?></strong></p>
    <table>
        <tr>
            <th>ID Program</th>
            <th>Nama Program</th>
            <th>Tanggal Dibuat</th>
        </tr>
        <?php while ($row = $program_list->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id_program']; ?></td>
            <td><?= htmlspecialchars($row['nama_program']); ?></td>
            <td><?= $row['tanggal_dibuat']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
