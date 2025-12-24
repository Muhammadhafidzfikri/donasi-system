<?php
session_start();
include '../config/db.php'; // Path ke file koneksi database
include '../config/auth.php';
// Periksa apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

// Pastikan form di-submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_donasi = $_POST['id_donasi'];
    $action = $_POST['action']; // terima atau tolak

    if ($action === 'terima') {
        $sql = "UPDATE donasi SET status_donasi = 'disetujui', komentar_admin = 'Tervirifikasi.' WHERE id_donasi = ?";
    } elseif ($action === 'tolak') {
        $sql = "UPDATE donasi SET status_donasi = 'ditolak', komentar_admin = 'Silakan perbaiki ulang.' WHERE id_donasi = ?";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_donasi);
    $stmt->execute();

    // Menampilkan pesan sebelum redirect
    if ($stmt->affected_rows > 0) {
        $_SESSION['message'] = "Status donasi telah diperbarui.";
    } else {
        $_SESSION['message'] = "Gagal memperbarui status donasi.";
    }

    // Redirect dengan pesan
    header("Location: lihat_perbaikan_donasi.php");
    exit;
}
?>
<?php
if (isset($_SESSION['message'])) {
    echo $_SESSION['message'];
    unset($_SESSION['message']); // Hapus pesan setelah ditampilkan
}
?>
