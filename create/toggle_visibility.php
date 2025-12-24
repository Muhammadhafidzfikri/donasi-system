<?php
include '../config/db.php';
include '../config/auth.php';


// Validasi parameter id dan visibility
if (!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['visibility']) || !is_numeric($_GET['visibility'])) {
    die("ID atau parameter visibility tidak valid.");
}

$id_program = (int)$_GET['id']; // Pastikan mengambil dari kolom `id_program`
$visibility = (int)$_GET['visibility']; // 0 atau 1

// Update status visibilitas di database
$sql = "UPDATE program_donasi SET is_visible = ? WHERE id_program = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Kesalahan dalam query: " . $conn->error);
}

$stmt->bind_param("ii", $visibility, $id_program);

if ($stmt->execute()) {
    echo "Visibilitas program berhasil diperbarui.";
    header("Location: list_program.php"); // Redirect kembali ke daftar program
    exit;
} else {
    die("Terjadi kesalahan saat memperbarui visibilitas: " . $stmt->error);
}
?>