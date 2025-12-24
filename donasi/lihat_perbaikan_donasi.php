<?php
session_start();
include '../config/db.php'; // Path ke file koneksi database
include '../config/auth.php';

if (!defined('DASHBOARD_INCLUDED')) {
    include 'header_side.php';
}
// Periksa apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}
// Query untuk mengambil data donasi
$sql = "SELECT d.id_donasi, u.name, d.keterangan, d.bukti_transaksi, d.tanggal_donasi 
        FROM donasi d 
        JOIN users u ON d.id_user = u.id
        WHERE d.status_donasi = 'perbaiki_diajukan'";

// Eksekusi query
$result = $conn->query($sql);

// Cek jika query gagal
if (!$result) {
    die('Query failed: ' . $conn->error);
}

?>
<!DOCTYPE html>
<htlang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi yang Diperbaiki</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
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
<body class="bg-gray-100 p-6">
    <br>
    <div class="container mx-auto p-6 bg-white rounded-lg shadow-lg text-center">
        <h1 class="text-2xl font-bold mb-6">Daftar Donasi yang Telah Diperbaiki</h1>
        <hr><br>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="bg-yellow-300 shadow-md rounded-lg p-4">
                    <h2 class="text-lg font-semibold">ID Donasi: <?php echo $row['id_donasi']; ?></h2>
                    <p><strong>Nama Pengguna:</strong> <?php echo htmlspecialchars($row['name']); ?></p>
                    <p><strong>Tanggal Donasi:</strong> <?php echo $row['tanggal_donasi']; ?></p>
                    <p><strong>Bukti Perbaikan:</strong> <a href="../uploads/perbaikan/<?php echo $row['bukti_transaksi']; ?>" target="_blank" class="text-blue-500 hover:underline">Lihat Bukti</a></p>
                    <div class="mt-4">
                    <div style="text-align: center;">
    <form action="verifikasi_perbaikan.php" method="POST" class="inline-block">
        <input type="hidden" name="id_donasi" value="<?php echo $row['id_donasi']; ?>">
        <button type="submit" name="action" value="terima" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Terima</button>
        <button type="submit" name="action" value="tolak" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Tolak</button>
    </form>
</div>

                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-span-1 sm:col-span-2 lg:col-span-3 bg-white shadow-md rounded-lg p-4">
                <br>
                <p class="text-center">Tidak ada donasi yang perlu perbaikan.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>