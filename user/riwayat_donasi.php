<?php
session_start();
include '../config/db.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil ID pengguna dari sesi
$user_id = $_SESSION['user_id'];

// Query untuk mengambil riwayat donasi
$sql = "SELECT d.id_donasi, d.nominal_donasi, d.status_donasi, d.tanggal_donasi, d.komentar_admin, p.nama_program
        FROM donasi d
        JOIN program_donasi p ON d.id_program = p.id_program
        WHERE d.id_user = ?
        ORDER BY d.tanggal_donasi DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Donasi</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-8">
        <h1 class="text-3xl font-bold text-center mb-6">Riwayat Donasi Anda</h1>

        <div class="bg-white shadow-md rounded p-4">
            <?php if ($result->num_rows > 0): ?>
                <table class="table-auto w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border px-4 py-2">#</th>
                            <th class="border px-4 py-2">Program Donasi</th>
                            <th class="border px-4 py-2">Nominal</th>
                            <th class="border px-4 py-2">Status</th>
                            <th class="border px-4 py-2">Tanggal</th>
                            <th class="border px-4 py-2">Komentar Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="border px-4 py-2 text-center"><?= $no++; ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['nama_program']); ?></td>
                            <td class="border px-4 py-2">Rp <?= number_format($row['nominal_donasi'], 0, ',', '.'); ?></td>
                            <td class="border px-4 py-2 text-center"><?= htmlspecialchars($row['status_donasi']); ?></td>
                            <td class="border px-4 py-2 text-center"><?= htmlspecialchars($row['tanggal_donasi']); ?></td>
                            <td class="border px-4 py-2"><?= htmlspecialchars($row['komentar_admin'] ?? '-'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-gray-500 text-center">Anda belum memiliki riwayat donasi.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
