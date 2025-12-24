<?php 
include '../config/db.php'; // Koneksi database

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // ID user yang login

$sql_pending = "
    SELECT 
        d.id_donasi,
        d.metode_pembayaran,
        p.nama_program, 
        d.nominal_donasi,
        d.tanggal_donasi,
        d.status_donasi,
        d.komentar_admin
    FROM 
        donasi d
    JOIN 
        program_donasi p ON d.id_program = p.id_program 
    WHERE 
        d.id_user = ? AND d.status_donasi IN ('pending', 'perbaiki_diajukan', 'ditolak')
    ORDER BY 
        d.tanggal_donasi DESC
";

$stmt_pending = $conn->prepare($sql_pending);
$stmt_pending->bind_param("i", $user_id); // Bind user ID untuk keamanan
$stmt_pending->execute();
$result_pending = $stmt_pending->get_result();


// Ambil transaksi yang disetujui
$sql_approved = "
SELECT 
    d.id_donasi,
    d.metode_pembayaran,
    p.nama_program, 
    d.nominal_donasi,
    d.tanggal_donasi,
    d.status_donasi,
    d.komentar_admin
FROM 
    donasi d
JOIN 
    program_donasi p ON d.id_program = p.id_program
WHERE 
    d.id_user = ? AND d.status_donasi = 'disetujui'
ORDER BY 
    d.tanggal_donasi DESC
";

$stmt_approved = $conn->prepare($sql_approved);
$stmt_approved->bind_param("i", $user_id);
$stmt_approved->execute();
$result_approved = $stmt_approved->get_result();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        
        <!-- Pending, Perbaiki Diajukan, Ditolak -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-700 mb-4">Status Donasi Anda</h2>
            <div class="overflow-x-auto">
            <table class="w-full table-auto border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border px-4 py-2">No</th>
                        <th class="border px-4 py-2">Nama Program</th>
                        <th class="border px-4 py-2">Nominal Donasi</th>
                        <th class="border px-4 py-2">Tanggal Donasi</th>
                        <th class="border px-4 py-2">Status Donasi</th>
                        <th class="border px-4 py-2">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_pending->num_rows > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($row = $result_pending->fetch_assoc()): ?>
                            
                            <tr>
                                <td class="border px-4 py-2 text-center"><?php echo $no++; ?></td>
                                <td class="border px-4 py-2 text-center"><?php echo htmlspecialchars($row['nama_program']); ?></td>
                                <td class="border px-4 py-2 text-center">Rp <?php echo number_format($row['nominal_donasi'], 0, ',', '.'); ?></td>
                                <td class="border px-4 py-2 text-center"><?php echo date('d-m-Y', strtotime($row['tanggal_donasi'])); ?></td>
                                <td class="border px-4 py-2 text-center">
                                    <?php 
                                        if ($row['status_donasi'] === 'pending') {
                                            echo '<span class="text-yellow-300 font-semibold">Pending</span>';
                                        } elseif ($row['status_donasi'] === 'disetujui') {
                                            echo '<span class="text-green-500 font-semibold">Perbaiki Disetujui</span>';
                                        } elseif ($row['status_donasi'] === 'perbaiki_diajukan') {
                                            echo '<span class="text-blue-500 font-semibold">Perbaiki Diajukan</span>';
                                        } elseif ($row['status_donasi'] === 'ditolak') {
                                            echo '<span class="text-red-500 font-semibold">Ditolak</span>';
                                        }
                                    ?>
                                </td>
                                <td class="border px-4 py-2 text-center"><?php echo htmlspecialchars($row['komentar_admin'] ?? '-'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="border px-4 py-2 text-center">Tidak ada donasi pending</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
        <!-- Transaksi Disetujui -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-700 mb-4">Transaksi Berhasil</h2>
            <div class="overflow-x-auto">
            <table class="w-full table-auto border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border px-4 py-2">No</th>
                        <th class="border px-4 py-2">Nama Program</th>
                        <th class="border px-4 py-2">Metode Pembayaran</th>
                        <th class="border px-4 py-2">Nominal Donasi</th>
                        <th class="border px-4 py-2">Tanggal Transaksi</th>
                        <th class="border px-4 py-2">Status Donasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result_approved->num_rows > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($row = $result_approved->fetch_assoc()): ?>
                            <tr>
                                <td class="border px-4 py-2 text-center"><?php echo $no++; ?></td>
                                <td class="border px-4 py-2 text-center"><?php echo htmlspecialchars($row['nama_program']); ?></td>
                                <td class="border px-4 py-2 text-center"><?php echo htmlspecialchars($row['metode_pembayaran']); ?></td>
                                <td class="border px-4 py-2 text-center">Rp <?php echo number_format($row['nominal_donasi'], 0, ',', '.'); ?></td>
                                <td class="border px-4 py-2 text-center"><?php echo date('d-m-Y', strtotime($row['tanggal_donasi'])); ?></td>
                                <td class="border px-4 py-2 text-center"><span class="text-green-500 font-semibold">Disetujui</span></td>
                            </tr>
                            
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="border px-4 py-2 text-center">Tidak ada donasi berhasil.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</body>
</html>