<?php
session_start();
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];

    // Validasi email
    if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Username harus berupa email yang valid.";
        header("Location: register.php");
        exit();
    }

    // Validasi password
    if (strlen($password) < 8) {
        $_SESSION['error'] = "Password harus minimal 8 karakter.";
        header("Location: ../register.php");
        exit();
    }

    // Hash password setelah validasi
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Validasi nomor telepon
    if (!preg_match('/^\+?[0-9]{10,15}$/', $phone)) { 
        $_SESSION['error'] = "Nomor telepon tidak valid. Gunakan angka saja, maksimal 15 karakter.";
        header("Location: ../register.php");
        exit();
    }

    // Cek apakah username (email) sudah ada
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['error'] = "Email sudah terdaftar. Silakan gunakan email lain.";
        header("Location: ../register.php");
        exit();
    }

    // Cek apakah nomor telepon sudah ada
    $sql = "SELECT * FROM users WHERE phone='$phone'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['error'] = "Nomor telepon sudah terdaftar. Gunakan nomor lain.";
        header("Location: ../register.php");
        exit();
    }

    // Simpan pengguna baru ke database dengan tanggal pendaftaran
    $registration_date = date('Y-m-d'); // Mendapatkan tanggal saat ini
    $sql = "INSERT INTO users (name, username, password, phone, registration_date) 
            VALUES ('$name', '$username', '$hashed_password', '$phone', '$registration_date')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Pendaftaran berhasil! Silakan login.";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['error'] = "Terjadi kesalahan. Silakan coba lagi.";
        header("Location: ../register.php");
        exit();
    }
}

$conn->close();
?>
