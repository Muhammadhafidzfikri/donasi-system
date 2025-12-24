<?php include 'includes/header.php'; ?>
<?php
session_start();
include 'config/db.php';


// Ambil program donasi yang masih aktif dan visible
$sql = "SELECT * FROM program_donasi WHERE status = 'aktif' AND tanggal_selesai >= CURDATE() AND is_visible = 1";
$result = $conn->query($sql);
?>
<?php
// Ambil program donasi yang masih aktif dan visible
$sql = "SELECT pd.*, 
               COALESCE(SUM(d.nominal_donasi), 0) AS total_terkumpul
        FROM program_donasi pd
        LEFT JOIN donasi d ON pd.id_program = d.id_program AND d.status_donasi = 'disetujui'
        WHERE pd.status = 'aktif' 
          AND pd.tanggal_selesai >= CURDATE() 
          AND pd.is_visible = 1
        GROUP BY pd.id_program";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ALZA el ROHMAH - Yayasan Anak Yatim dan Dhuafa. Membantu menciptakan masa depan yang lebih baik bagi anak-anak yang membutuhkan.">
    <meta name="keywords" content="donasi, yayasan anak yatim, dhuafa, bantuan sosial, peduli sesama, ALZA el ROHMAH, anak yatim piatu">
    <meta name="author" content="ALZA el ROHMAH">
    <title>ALZA el ROHMAH: Peduli Anak Yatim dan Dhuafa</title>
    
    <!-- Tambahkan link Tailwind CSS untuk styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        html, body {
            height: 100%; /* Memastikan html dan body mengisi seluruh tinggi layar */
            margin: 0; /* Menghapus margin default */
            padding: 0; /* Menghapus padding default */
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-image: url("assets/images/back_dash.png");
            background-size: cover;
            background-position: center;
        }
    </style>
  </head>
  <body class="bg-gray-100 min-h-screen flex items-center text-justify justify-center">
     
    <br>
  <div class="container mx-auto p-6 bg-white rounded-lg shadow-lg text-justify">
      <h1 class="text-3xl font-bold mb-6 text-center">Program Donasi Aktif</h1>
      <div class="container mx-auto px-4 mt-8">
      <hr><br>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        
        // Loop card program donasi
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $foto_program = !empty($row['foto']) ? 'uploads/' . htmlspecialchars($row['foto']) : 'default.jpg';
                
                // Hitung persentase progress
                $progress = ($row['total_terkumpul'] / $row['nominal_goals']) * 100;
                $progress = $progress > 100 ? 100 : $progress; // Batasi progress maksimal 100%

                echo "
                <div class='bg-white rounded-lg shadow-lg overflow-hidden w-64 mx-auto'>
                
                    <img src='" . $foto_program . "' alt='" . htmlspecialchars($row['nama_program']) . "' class='w-full h-32 object-cover'>
                    <div class='p-3'>
                        <h3 class='text-sm font-bold truncate'>" . htmlspecialchars($row['nama_program']) . "</h3>
                        <p class='text-xs text-gray-600 mt-1 truncate'>" . htmlspecialchars($row['keterangan']) . "</p>
                        
                        <!-- Informasi Batas Akhir -->
                        <p class='text-xs text-gray-500 mt-2'>Batas Akhir: " . date('d-m-Y', strtotime($row['tanggal_selesai'])) . "</p>
                        
                        <!-- Progress Bar -->
                        <div class='mt-2'>
                            <div class='flex items-center'>
                                <span class='text-yellow-500 font-bold text-sm'>Rp " . number_format($row['total_terkumpul'], 0, ',', '.') . "</span>
                                <span class='text-gray-500 text-xs ml-2'>dari Rp " . number_format($row['nominal_goals'], 0, ',', '.') . "</span>
                            </div>
                            <div class='w-full bg-gray-200 rounded-full h-2 mt-2'>
                                <div class='bg-yellow-500 h-2 rounded-full' style='width: " . $progress . "%'></div>
                            </div>
                            <p class='text-xs text-gray-600 mt-1'>" . round($progress, 2) . "% Tercapai</p>
                        </div>
                        
                        <!-- Tombol Donasi -->
                        <a href='donasi/buat_donasi.php?id=" . $row['id_program'] . "' class='bg-green-600 text-white text-xs font-bold py-2 px-4 rounded-full mt-3 inline-block text-center w-full'>DONASI</a>
                    </div>
                </div>
                ";
            }
        } else {
            echo "<p class='text-center text-sm font-semibold text-gray-600'>Tidak ada program donasi aktif yang dapat ditampilkan.</p>";
        }
        ?>
    </div>
</div>
</div>
    </div>
</body>
</html>
