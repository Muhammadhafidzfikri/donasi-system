<?php
include '../config/auth.php';
include '../config/db.php';
// Periksa apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '../config/db.php';

    $nama_program = $_POST['nama_program'];
    $keterangan = $_POST['keterangan'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $virtual_account = $_POST['virtual_account'];
    $nominal_goals = $_POST['nominal_goals'];
    $tanggal_dibuat = date('Y-m-d');

    // Validasi tanggal
    if ($tanggal_mulai < $tanggal_dibuat) {
        echo "Tanggal mulai tidak boleh lebih awal dari tanggal hari ini.";
        exit();
    }
    if ($tanggal_selesai <= $tanggal_mulai) {
        echo "Tanggal selesai harus lebih besar dari tanggal mulai.";
        exit();
    }
    
    // Validasi dan proses unggah foto
    $foto = $_FILES['foto'];
    if ($foto['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../uploads/"; // Direktori tempat foto disimpan
        $target_file = $target_dir . basename($foto['name']);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validasi tipe file (hanya gambar)
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $allowed_types)) {
            echo "Hanya file gambar (JPG, JPEG, PNG, GIF) yang diperbolehkan.";
            exit();
        }

        // Pindahkan file yang diunggah ke direktori tujuan
        if (!move_uploaded_file($foto['tmp_name'], $target_file)) {
            echo "Gagal mengunggah foto.";
            exit();
        }

        $foto_name = basename($foto['name']); // Nama file untuk disimpan di database
    } else {
        $foto_name = null; // Jika tidak ada foto diunggah
    }

    // Simpan ke database
    $sql = "INSERT INTO program_donasi (nama_program, keterangan, tanggal_dibuat, tanggal_mulai, tanggal_selesai, virtual_account, nominal_goals, foto, total_terkumpul, status, is_visible)
            VALUES ('$nama_program', '$keterangan', '$tanggal_dibuat', '$tanggal_mulai', '$tanggal_selesai', '$virtual_account', '$nominal_goals', '$foto_name', 0, 'aktif', TRUE)";

    if ($conn->query($sql) === TRUE) {
        echo "Program donasi berhasil dibuat.";
        header("Location: ../admin/admin_dashboard.php");
        exit();
    } else {
        echo "Terjadi kesalahan: " . $conn->error;
    }

    $conn->close();
}

?>


