<?php
require '../config/db.php';
include '../config/auth.php';

if (!defined('DASHBOARD_INCLUDED')) {
    include 'header_side.php';
}

$nama_pengguna = '';  // Inisialisasi variabel
$nominal_donasi = '';
$bukti_transfer = '';
$status_donasi = '';

    if (isset($_GET['id_donasi'])) {
    $id_donasi = $_GET['id_donasi'];

    // Ambil data donasi dan nama pengguna berdasarkan id_donasi
    $sql = "SELECT d.id_donasi, d.nominal_donasi, d.bukti_transaksi, d.status_donasi, u.name 
            FROM donasi d
            JOIN users u ON d.id_user = u.id
            WHERE d.id_donasi = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_donasi);  // Pastikan tipe data yang dikirimkan sesuai (integer)
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $donasi = $result->fetch_assoc();
        // Jika data donasi ditemukan, ambil nilai-nilai
        $nama_pengguna = $donasi['name'];
        $nominal_donasi = $donasi['nominal_donasi'];
        $bukti_transfer = $donasi['bukti_transaksi'];
        $status_donasi = $donasi['status_donasi'];
    } else {
        echo "Donasi tidak ditemukan.";
        exit;
    }
}

// Verifikasi Donasi
if (isset($_POST['verifikasi'])) {
    $status = $_POST['status'];
    $nominal = $_POST['nominal'];  // Menangkap nominal yang di-input
    $bukti_transfer = $_POST['bukti_transfer'];  // Menangkap bukti transfer yang di-input

    // Memeriksa apakah status adalah 'ditolak'
    if ($status == 'ditolak') {
        // Jika status ditolak, beri komentar admin
        $komentar_admin = "Silakan perbaiki bukti transfer atau data yang salah.";
        $stmt = $conn->prepare("UPDATE donasi SET status_donasi = ?, nominal_donasi = ?, bukti_transaksi = ?, komentar_admin = ? WHERE id_donasi = ?");
        $stmt->bind_param("sssss", $status, $nominal, $bukti_transfer, $komentar_admin, $id_donasi);

    } else {
        // Jika status disetujui, perbarui status tanpa komentar admin
        $komentar_admin = "Terverifikasi.";
        $stmt = $conn->prepare("UPDATE donasi SET status_donasi = ?, nominal_donasi = ?, bukti_transaksi = ?, komentar_admin = ? WHERE id_donasi = ?");
        $stmt->bind_param("sssss", $status, $nominal, $bukti_transfer, $komentar_admin, $id_donasi);

    }
    
    echo "UPDATE donasi SET status_donasi = '$status', nominal_donasi = '$nominal', bukti_transaksi = '$bukti_transfer' WHERE id_donasi = '$id_donasi'";
    $stmt->execute();
    echo "Status donasi, nominal, dan bukti transfer berhasil diperbarui.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Donasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }
        .container {
            max-width: 900px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        h3 {
            margin-top: 0;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            text-align: left;
            padding: 10px;
            border: 1px solid #ddd;
        }
        table th {
            background-color: #f4f4f9;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        a {
            text-decoration: none;
            color: #007bff;
        }
        a:hover {
            text-decoration: underline;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            font-weight: bold;
        }
        input, select, button {
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h3>Daftar Donasi Pending</h3>
        <?php
        // Query untuk menampilkan donasi yang statusnya 'pending'
        $sql_pending = "SELECT d.id_donasi, u.name, d.nominal_donasi, d.bank_tujuan, d.tanggal_donasi 
                        FROM donasi d
                        JOIN users u ON d.id_user = u.id
                        WHERE d.status_donasi = 'pending'";

        $result_pending = $conn->query($sql_pending);

        if ($result_pending->num_rows > 0) {
            echo "<table>
                    <tr>
                        <th>ID Donasi</th>
                        <th>Nama Pengguna</th>
                        <th>Nominal Donasi</th>
                        <th>Bank Tujuan</th>
                        <th>Tanggal Donasi</th>
                        <th>Action</th>
                    </tr>";

            while ($donasi = $result_pending->fetch_assoc()) {
                echo "<tr>
                        <td>" . $donasi['id_donasi'] . "</td>
                        <td>" . htmlspecialchars($donasi['name']) . "</td>
                        <td>" . number_format($donasi['nominal_donasi'], 2) . "</td>
                        <td>" . htmlspecialchars($donasi['bank_tujuan']) . "</td>
                        <td>" . htmlspecialchars($donasi['tanggal_donasi']) . "</td>
                        <td><a href='verifikasi_donasi.php?id_donasi=" . $donasi['id_donasi'] . "'>Verifikasi</a></td>
                    </tr>";
            }

            echo "</table>";
        } else {
            echo "<p>Tidak ada donasi pending.</p>";
        }
        ?>

        <!-- Form Verifikasi Donasi -->
        <?php if (isset($id_donasi)): ?>
            <form action="verifikasi_donasi.php?id_donasi=<?= htmlspecialchars($id_donasi) ?>" method="POST">
                <h3>Nama Pengguna: <?= htmlspecialchars($nama_pengguna) ?></h3>

                <label for="status">Status:</label>
                <select name="status" required>
                    <option value="disetujui" <?= $status_donasi == 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
                    <option value="ditolak" <?= $status_donasi == 'ditolak' ? 'selected' : '' ?>>Perbaiki</option>
                </select>

                <label for="nominal">Nominal Donasi:</label>
                <input type="number" name="nominal" value="<?= htmlspecialchars($nominal_donasi) ?>" required>

                <label for="bukti_transfer">Bukti Transfer:</label>
                <input type="text" name="bukti_transfer" value="<?= htmlspecialchars($bukti_transfer) ?>" required>

                <button type="submit" name="verifikasi">Perbarui Status</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
