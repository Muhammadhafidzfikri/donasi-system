<?php
session_start();
include '../config/db.php'; // Pastikan untuk menyesuaikan dengan konfigurasi database Anda

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data username dan password dari form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek login untuk pengguna
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Simpan data ke dalam sesi
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_phone'] = $user['phone']; // Ambil nomor telepon
            $_SESSION['user_username'] = $user['username']; // Ambil email
            header("Location: ../user/user_dashboard.php");
            exit();
        }
    }

    // Cek login untuk admin
    $sql = "SELECT * FROM admin WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        // Verifikasi password
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name']; // Jika admin punya nama
            header("Location: ../admin/admin_dashboard.php");
            exit();
        }
    }

    // Jika login gagal
    $_SESSION['login_error'] = "Username atau password salah.";
    header("Location: ../login.php"); // Kembali ke halaman login jika gagal
    exit();
}

$conn->close();
?>
