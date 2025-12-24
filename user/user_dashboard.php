<?php
session_start();
include '../config/db.php'; // Pastikan file konfigurasi database di-include

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Ambil data pengguna dari database menggunakan user_id yang ada di sesi
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Query gagal dipersiapkan: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "Pengguna tidak ditemukan.";
    exit();
}

// Ambil donasi dengan status 'perbaiki'
$sql = "SELECT * FROM donasi WHERE id_user = ? AND status_donasi = 'ditolak'";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Query gagal dipersiapkan: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$donasi_result = $stmt->get_result();
?>

<?php include 'user_header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Donasi</title>
    <link rel="stylesheet" href="path_to_your_css_file.css">
</head>
<body>
<div class="container mx-auto mt-10">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-lg shadow-md md:col-span-3">
            <h2 class="text-2xl font-bold mb-4">
                Welcome, <?php echo htmlspecialchars($user['name']); ?>!
            </h2>
            <p class="text-gray-700 mb-4 text-justify">
            Kami sangat senang Anda telah bergabung! Terima kasih telah mendaftar dan menjadi bagian dari upaya mulia ini. Setiap langkah yang Anda ambil di sini adalah langkah menuju perubahan yang lebih baik bagi mereka yang membutuhkan.
            Di dashboard ini, Anda akan menemukan berbagai informasi dan fitur yang dirancang untuk memudahkan Anda dalam berkontribusi. Anda dapat melihat riwayat donasi, memilih program yang ingin didukung, dan mendapatkan update mengenai 
            Hasil dari sumbangan Anda. Kami percaya bahwa bersama-sama, kita bisa membuat perbedaan yang signifikan. Setiap donasi, sekecil apapun, memiliki makna dan pengaruh yang besar. Mari kita terus berkolaborasi untuk menciptakan dunia 
            yang lebih baik.Jika Anda memiliki pertanyaan atau butuh bantuan, jangan ragu untuk menghubungi tim kami. Kami siap membantu Anda! <br>Terima kasih atas kepedulian dan dukungan Anda. Mari kita wujudkan harapan bersama!
            </p>
        </div>
    </div>

    
<?php // Cek flash message
if (isset($_SESSION['flash_message'])) {
    $flash_message = $_SESSION['flash_message'];
    $flash_type = $_SESSION['flash_type'];
    $bg_color = $flash_type === 'success' ? '#d4edda' : '#f8d7da';
    $text_color = $flash_type === 'success' ? '#155724' : '#721c24';
    $border_color = $flash_type === 'success' ? '#c3e6cb' : '#f5c6cb';

    echo "<div style='padding: 10px; margin: 10px 0; background-color: $bg_color; color: $text_color; border: 1px solid $border_color; border-radius: 5px;'>
            $flash_message
          </div>";

    // Hapus flash message setelah ditampilkan
    unset($_SESSION['flash_message']);
    unset($_SESSION['flash_type']);
}?>
<?php if ($donasi_result->num_rows > 0): ?>
    <?php while ($donasi = $donasi_result->fetch_assoc()): ?>
        <div class="donasi bg-white shadow-md rounded p-4 mb-4">
        <h1 class="text-3xl font-bold text-center mb-6">Donasi Memerlukan Perbaikan</h1>
        
            <p>Nominal: Rp <?= number_format($donasi['nominal_donasi'], 0, ',', '.'); ?></p>
            <p>Status: Memerlukan Perbaikan</p>
            <p>Alasan: <?= htmlspecialchars($donasi['komentar_admin']); ?></p>
            <form action="perbaiki_donasi.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_donasi" value="<?= $donasi['id_donasi']; ?>">
                <label for="bukti_baru">Unggah Bukti Transfer Baru:</label>
                <input type="file" name="bukti_baru" required>
                <button type="submit">Unggah</button>
            </form>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p class="text-center text-gray-500">Belum ada donasi yang memerlukan perbaikan.</p>
<?php endif; ?>


<div class="bg-white shadow-md rounded p-4">
        <h1 class="text-3xl font-bold text-center mb-6">Riwayat Donasi Anda</h1>
        <?php
        $sql = "SELECT d.id_donasi, d.nominal_donasi, d.status_donasi, d.tanggal_donasi, d.komentar_admin, p.nama_program
                FROM donasi d
                JOIN program_donasi p ON d.id_program = p.id_program
                WHERE d.id_user = ?
                ORDER BY d.tanggal_donasi DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $riwayat_result = $stmt->get_result();
        ?>

        <?php if ($riwayat_result->num_rows > 0): ?>
            <table class="table-auto w-full border-collapse">
                <thead>
                <tr class="bg-gray-200">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Program Donasi</th>
                    <th class="border px-4 py-2">Nominal</th>
                    <th class="border px-4 py-2">Status</th>
                    <th class="border px-4 py-2">Tanggal</th>
                    <th class="border px-4 py-2">Keterangan</th>
                </tr>
                </thead>
                <tbody>
                <?php $no = 1; while ($row = $riwayat_result->fetch_assoc()): ?>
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
