<?php

// Pastikan session dimulai jika diperlukan
session_start();
include '../config/db.php'; // Pastikan path ke file koneksi benar

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_donasi = $_POST['id_donasi'];
    $komentar_admin = $_POST['komentar_admin'];

    $sql = "UPDATE donasi SET status_donasi = 'perbaiki', komentar_admin = ? WHERE id_donasi = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $komentar_admin, $id_donasi);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "Donasi telah ditandai untuk perbaikan.";
    } else {
        echo "Gagal memperbarui donasi.";
    }
} else {
    echo "Permintaan tidak valid.";
}
?>
<html>
<form action="update_donasi.php" method="POST">
    <input type="hidden" name="id_donasi" value="<!-- ID Donasi -->">
    <textarea name="komentar_admin" placeholder="Masukkan alasan perbaikan" required></textarea>
    <button type="submit">Tandai untuk Perbaikan</button>
</form>
</html>