<?php
session_start();
include '../config/db.php'; // Pastikan koneksi ke database


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['id_donasi']) || empty($_FILES['bukti_baru']['name'])) {
        $_SESSION['flash_message'] = 'File belum diunggah atau data tidak valid.';
        $_SESSION['flash_type'] = 'error';
        header("Location: user_dashboard.php");
        exit();
    }

    $id_donasi = $_POST['id_donasi'];

    // Validasi dan unggah file
    $upload_dir = '../uploads/perbaikan/';
    $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_name = basename($_FILES['bukti_baru']['name']);
    $target_file = $upload_dir . uniqid() . '_' . $file_name;
    $file_type = mime_content_type($_FILES['bukti_baru']['tmp_name']);

    if (in_array($file_type, $allowed_types)) {
        if (move_uploaded_file($_FILES['bukti_baru']['tmp_name'], $target_file)) {
            // Perbarui data donasi di database
            $sql = "UPDATE donasi SET bukti_transaksi = ?, status_donasi = 'perbaiki_diajukan' WHERE id_donasi = ?";
            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("si", $target_file, $id_donasi);
                if ($stmt->execute()) {
                    $_SESSION['flash_message'] = 'Bukti transfer berhasil diunggah.';
                    $_SESSION['flash_type'] = 'success';
                } else {
                    $_SESSION['flash_message'] = 'Terjadi kesalahan saat menyimpan data.';
                    $_SESSION['flash_type'] = 'error';
                }
                $stmt->close();
            } else {
                $_SESSION['flash_message'] = 'Query gagal dipersiapkan.';
                $_SESSION['flash_type'] = 'error';
            }
        } else {
            $_SESSION['flash_message'] = 'Gagal mengunggah file.';
            $_SESSION['flash_type'] = 'error';
        }
    } else {
        $_SESSION['flash_message'] = 'Format file tidak didukung. Hanya JPG, PNG, atau PDF yang diperbolehkan.';
        $_SESSION['flash_type'] = 'error';
    }

    header("Location: user_dashboard.php");
    exit();
}
?>
