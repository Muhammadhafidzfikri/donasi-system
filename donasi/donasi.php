<?php
require '../config/db.php'; // Menghubungkan ke file konfigurasi database

// Ambil data donasi dengan status "pending"
$sql = "SELECT d.id_donasi, u.name, d.nominal_donasi, d.bank_tujuan, d.bukti_transaksi, d.tanggal_donasi, d.status_donasi
        FROM donasi d
        JOIN users u ON d.id_user = u.id
        WHERE d.status_donasi = 'pending'"; // Ambil donasi dengan status pending

// Eksekusi query
$result = $conn->query($sql);

// Cek apakah ada donasi dengan status "pending"
if ($result->num_rows > 0) {
    // Loop untuk menampilkan setiap donasi
    while ($donasi = $result->fetch_assoc()) {
        echo "<h3>Donasi ID: " . htmlspecialchars($donasi['id_donasi']) . "</h3>";
        echo "Nama Pengguna: " . htmlspecialchars($donasi['name']) . "<br>";
        echo "Nominal Donasi: Rp " . number_format($donasi['nominal_donasi'], 0, ',', '.') . "<br>";
        echo "Bank Tujuan: " . htmlspecialchars($donasi['bank_tujuan']) . "<br>";
        echo "Tanggal Donasi: " . htmlspecialchars($donasi['tanggal_donasi']) . "<br>";
        
        // Menampilkan bukti transfer sebagai link yang dapat diklik
        echo "Bukti Transfer: <a href='/uploads/transaksi" . htmlspecialchars($donasi['bukti_transaksi']) . "' target='_blank'>Lihat Bukti</a><br>";
        
        // Tampilkan status donasi
        echo "Status Donasi: " . htmlspecialchars($donasi['status_donasi']) . "<br>";
        echo "<hr>";  // Pembatas antar donasi
    }
} else {
    // Jika tidak ada donasi pending
    echo "Tidak ada donasi pending.";
}
?>

