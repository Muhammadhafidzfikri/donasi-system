<?php
include '../config/auth.php';
include '../config/db.php';
if (!defined('DASHBOARD_INCLUDED')) {
    include 'header_side.php';
}

// Periksa apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}
// Periksa koneksi ke database
if (!$conn) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// Ambil data semua program dari database
$sql = "SELECT * FROM program_donasi ORDER BY tanggal_mulai DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Program Donasi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

</head>
<body class="bg-gray-100">

    <div class="container mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg">
    <div class="flex items-center text-center justify-between mb-6">
    <h3 class="text-2xl font-bold text-gray-800">Buat Program Donasi Baru</h3>
    <a href="../admin/buat_program_donasi.php" 
       class="bg-green-500 text-white py-2 px-4 rounded-lg shadow hover:bg-green-600 transition duration-300 flex items-center gap-2">
        <span class="text-lg font-bold">+</span>
        Tambah Program Donasi
    </a>
</div>
<hr>
        <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">Daftar Program Donasi</h1>
        
        <table class="table-auto border-collapse w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border border-gray-300 px-4 py-2 text-left">Nama Program</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Tanggal Mulai</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Tanggal Selesai</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): 
                        $id = isset($row['id']) ? htmlspecialchars($row['id']) : '';
                        $is_visible = isset($row['is_visible']) ? $row['is_visible'] : 0;
                        $nama_program = isset($row['nama_program']) ? htmlspecialchars($row['nama_program']) : 'N/A';
                        $tanggal_mulai = isset($row['tanggal_mulai']) ? htmlspecialchars($row['tanggal_mulai']) : 'N/A';
                        $tanggal_selesai = isset($row['tanggal_selesai']) ? htmlspecialchars($row['tanggal_selesai']) : 'N/A';
                    ?>
                        <tr class="hover:bg-gray-100">
                            <td class="border border-gray-300 px-4 py-2"><?php echo $nama_program; ?></td>
                            <td class="border border-gray-300 px-4 py-2"><?php echo $tanggal_mulai; ?></td>
                            <td class="border border-gray-300 px-4 py-2"><?php echo $tanggal_selesai; ?></td>
                            <td class="border border-gray-300 px-4 py-2">
                                <?php echo $is_visible ? "<span class='text-green-500 font-semibold'>Ditampilkan</span>" : "<span class='text-red-500 font-semibold'>Disembunyikan</span>"; ?>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <a href="../create/edit_program.php?id=<?php echo $row['id_program']; ?>" class="text-blue-500 hover:underline">Edit</a>
                                <span class="mx-1">|</span>
                                <a href="../create/delete_program.php?id=<?php echo $row['id_program']; ?>" onclick="return confirm('Yakin ingin menghapus program ini?');" class="text-red-500 hover:underline">Hapus</a>
                                <span class="mx-1">|</span>
                                <a href="../create/toggle_visibility.php?id=<?php echo $row['id_program']; ?>&visibility=<?php echo $row['is_visible'] ? 0 : 1; ?>" class="text-green-500 hover:underline">
                                    <?php echo $row['is_visible'] ? "Sembunyikan" : "Tampilkan"; ?>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="border border-gray-300 px-4 py-2 text-center text-gray-500">Belum ada program donasi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
// Hanya tutup tag HTML jika header di-include
if (!defined('DASHBOARD_INCLUDED')) {
    echo '</body></html>';
}
?>
</body>
</html>