<?php
require '../config/db.php';
$sql = "SELECT d.id_donasi, u.name, d.nominal_donasi, d.bank_tujuan, d.bukti_transaksi, d.tanggal_donasi
        FROM donasi d
        JOIN users u ON d.id_user = u.id    
        WHERE d.status_donasi = 'pending'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo '<div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: justify; text-justify;">';
    
    while ($donasi = $result->fetch_assoc()) {
        echo '<div style="border: 1px solid #ccc; border-radius: 8px; padding: 15px; width: 250px; box-shadow: 2px 2px 5px rgba(0,0,0,0.1); background-color: yellow;">';
        echo '<h3 style="margin: 0 0 10px;">Nama: ' . htmlspecialchars($donasi['name']) . '</h3>';
        echo '<p><strong>Nominal:</strong> ' . htmlspecialchars($donasi['nominal_donasi']) . '</p>';
        echo '<p><strong>Bank Tujuan:</strong> ' . htmlspecialchars($donasi['bank_tujuan']) . '</p>';
        echo '<p><strong>Tanggal:</strong> ' . htmlspecialchars($donasi['tanggal_donasi']) . '</p>';
        echo '<p><strong>Bukti Transaksi:</strong> <a href="../uploads/transaksi/' . htmlspecialchars($donasi['bukti_transaksi']) . '" target="_blank">Lihat Bukti</a></p>';
        echo '</div>'; // end of card
    }
    
    echo '</div>'; // end of container
} else {
    echo '<p>Tidak ada donasi pending.</p>';
}
?>

