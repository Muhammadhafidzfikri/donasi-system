<?php

include '../config/db.php';
include '../config/auth.php';


// Ambil data total user
$sql_users = "SELECT COUNT(*) AS total_user FROM users";
$result_users = $conn->query($sql_users);
$total_user = ($result_users && $result_users->num_rows > 0) ? $result_users->fetch_assoc()['total_user'] : 0;
$sql_users = "SELECT COUNT(*) AS total_user FROM users";
$result_users = $conn->query($sql_users);

if ($result_users->num_rows > 0) {
    $total_user = $result_users->fetch_assoc()['total_user'];
} else {
    $total_user = 0;
}

// Ambil data total program donasi
$sql_programs = "SELECT COUNT(*) AS total_program FROM program_donasi";
$result_programs = $conn->query($sql_programs);
$total_program = $result_programs->fetch_assoc()['total_program'];



// Ambil data total program donasi
$sql_approved = "SELECT COUNT(*) AS total_approved FROM donasi WHERE status_donasi = 'disetujui'";
$result_approved = $conn->query($sql_approved);
$row_approved = $result_approved->fetch_assoc();
$total_approved = $row_approved['total_approved'] ?? 0;

// Ambil data total program donasi
$sql_pending = "SELECT COUNT(*) AS total_pending FROM donasi WHERE status_donasi = 'pending'";
$result_pending = $conn->query($sql_pending);
$row_pending = $result_pending->fetch_assoc();
$total_pending = $row_pending['total_pending'] ?? 0;

// Ambil data total program donasi
$sql_ditolak = "SELECT COUNT(*) AS total_ditolak FROM donasi WHERE status_donasi = 'ditolak'";
$result_ditolak = $conn->query($sql_ditolak);
$row_ditolak = $result_ditolak->fetch_assoc();
$total_ditolak = $row_ditolak['total_ditolak'] ?? 0;

// Ambil data total program donasi
$sql_perbaiki_diajukan = "SELECT COUNT(*) AS total_perbaiki_diajukan FROM donasi WHERE status_donasi = 'perbaiki_diajukan'";
$result_perbaiki_diajukan = $conn->query($sql_perbaiki_diajukan);
$row_perbaiki_diajukan = $result_perbaiki_diajukan->fetch_assoc();
$total_perbaiki_diajukan = $row_perbaiki_diajukan['total_perbaiki_diajukan'] ?? 0;

$approved_bg_class = $total_approved > 0 ? 'bg-green-200' : 'bg-white';
$pending_bg_class = $total_pending > 0 ? 'bg-yellow-200' : 'bg-white';
$ditolak_bg_class = $total_ditolak > 0 ? 'bg-red-400' : 'bg-white';
$perbaiki_diajukan_bg_class = $total_perbaiki_diajukan > 0 ? 'bg-yellow-200' : 'bg-white';

?>
<html>
  <head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  </head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="container mx-auto p-6 bg-white rounded-lg shadow-lg text-center">
    <h1 class="text-3xl font-bold text-justify">Statistik</h1>
    <hr>
    <br>
    <div class="stats">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <h3 class="text-xl font-bold">Total Pengguna</h3>
          <p class="text-gray-600"><?= $total_user; ?></p>
          <a href="pencarian/KontrolPencarian.php" class="text-blue-300 hover:underline">
            Lihat Detail <i class="fa fa-eye"></i>
          </a>
        </div>

        <!-- Disetujui -->
        <div class="p-6 rounded-lg shadow-lg <?= $approved_bg_class; ?>">
          <h3 class="text-xl font-bold">Berhasil</h3>
          <p class="text-gray-600"><?= $total_approved; ?></p>
          <a href="pencarian/KontrolPencarian.php" class="text-blue-300 hover:underline">
          Lihat Detail <i class="fa fa-eye"></i>
          </a>
        </div>

        <!-- Pending -->
        <div class="p-6 rounded-lg shadow-lg <?= $pending_bg_class; ?>">
          <h3 class="text-xl font-bold">Pending</h3>
          <p class="text-gray-600"><?= $total_pending; ?></p>
          <a href="../donasi/verifikasi_donasi.php" class="text-blue-300 hover:underline">
          Lihat Detail <i class="fa fa-eye"></i>
          </a>
        </div>

        <!-- Ditolak -->
        <div class="p-6 rounded-lg shadow-lg <?= $ditolak_bg_class; ?>">
          <h3 class="text-xl font-bold">Ditolak</h3>
          <p class="text-gray-600"><?= $total_ditolak; ?></p>
          <a href="pencarian/KontrolPencarian.php" class="text-blue-300 hover:underline">
          Lihat Detail <i class="fa fa-eye"></i>
        </a>
        </div>

        <!-- Perbaiki Diajukan -->
        <div class="p-6 rounded-lg shadow-lg <?= $perbaiki_diajukan_bg_class; ?>">
          <h3 class="text-xl font-bold">Perbaikan</h3>
          <p class="text-gray-600"><?= $total_perbaiki_diajukan; ?></p>
          <a href="../donasi/lihat_perbaikan_donasi.php" class="text-blue-300 hover:underline">
          Lihat Detail <i class="fa fa-eye"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
  </body>
</html>
