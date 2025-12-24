<?php
include '../config/db.php';

// Ambil data total user
$sql_users = "SELECT COUNT(*) AS total_user FROM users";
$result_users = $conn->query($sql_users);
$total_user = ($result_users && $result_users->num_rows > 0) ? $result_users->fetch_assoc()['total_user'] : 0;
$sql_users = "SELECT COUNT(*) AS total_user FROM users";
$result_users = $conn->query($sql_users);

if ($result_users->num_rows > 0) {
    $total_user = $result_users->fetch_assoc()['total_user'];
} else {
    $total_user = 0;
}


// Ambil daftar user
$sql_user_list = "SELECT id, name, username, phone, registration_date FROM users ORDER BY registration_date DESC";
$user_list = $conn->query($sql_user_list);

$conn->close();
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="path/to/your/styles.css"> <!-- Ganti dengan path CSS Anda -->
</head>
<body>
    <div class="dashboard container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">List Pengguna</h1>

        <!-- Tampilkan Total User -->
        <div class="stats mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-4">
                <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                    <h3 class="text-xl font-bold">Total Users</h3>
                    <p class="text-gray-600"><?= $total_user; ?></p>
                </div>
                <!-- Tambahkan elemen lain sesuai kebutuhan -->
            </div>
        </div>

        <!-- Tampilkan Daftar User -->
        <h2 class="text-2xl font-bold mb-4">Recent Users</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded-lg shadow-lg">
                <thead>
                    <tr>
                        <th class="py-2 px-4 bg-gray-800 text-white">ID</th>
                        <th class="py-2 px-4 bg-gray-800 text-white">Nama</th>
                        <th class="py-2 px-4 bg-gray-800 text-white">Email</th>
                        <th class="py-2 px-4 bg-gray-800 text-white">Tanggal Registrasi</th>
                        <th class="py-2 px-4 bg-gray-800 text-white">Nomor Telepon</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($user_list && $user_list->num_rows > 0): ?>
                        <?php while ($row = $user_list->fetch_assoc()): ?>
                            <tr>
                                <td class="border px-4 py-2"><?= $row['id']; ?></td>
                                <td class="border px-4 py-2"><?= htmlspecialchars($row['name']); ?></td>
                                <td class="border px-4 py-2"><?= htmlspecialchars($row['username']); ?></td>
                                <td class="border px-4 py-2"><?= $row['registration_date']; ?></td>
                                <td class="border px-4 py-2"><?= $row['phone']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center border px-4 py-2">Belum ada user terdaftar.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
