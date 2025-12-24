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
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if (!$user) {
        echo "Pengguna tidak ditemukan.";
        exit();
    }
    
    // Simpan data ke variabel untuk digunakan di halaman
    $user_name = $user['name'];
    $user_phone = $user['phone'];
    $user_username = $user['username']; // Ambil username dari database
    ?>

<?php 
include'user_header.php';?>