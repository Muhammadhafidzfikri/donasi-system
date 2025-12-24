<?php
require '../config/db.php';
session_start();

// Mengambil ID pengguna dari sesi
$id_user = $_SESSION['user_id'];  

// Mengambil riwayat transaksi pengguna
$stmt = $pdo->prepare("SELECT t.id_transaksi, p.nama_program, t.nominal_donasi, t.bukti_transfer, t.status_transaksi, t.tanggal_transaksi
                       FROM transaksi t
                       JOIN program_donasi p ON t.id_program = p.id_program
                       WHERE t.id_user = ?");
$stmt->execute([$id_user]);

$transaksi = $stmt->fetchAll();

foreach ($transaksi as $row) {
    echo "Program: " . $row['nama_program'] . "<br>";
    echo "Nominal Donasi: " . $row['nominal_donasi'] . "<br>";
    echo "Bukti Transfer: " . $row['bukti_transfer'] . "<br>";
    echo "Status: " . $row['status_transaksi'] . "<br>";
    echo "Tanggal: " . $row['tanggal_transaksi'] . "<br><hr>";
}
?>
