<?php
// Koneksi database
include '../config/db.php';

// Total nominal per bulan
$sql_bulanan = "SELECT YEAR(tanggal_donasi) AS tahun, MONTH(tanggal_donasi) AS bulan, SUM(nominal_donasi) AS total_bulanan 
                FROM donasi 
                WHERE status_donasi = 'disetujui' 
                GROUP BY YEAR(tanggal_donasi), MONTH(tanggal_donasi)";
$result_bulanan = $conn->query($sql_bulanan);

// Total nominal per tahun
$sql_tahunan = "SELECT YEAR(tanggal_donasi) AS tahun, SUM(nominal_donasi) AS total_tahunan 
                FROM donasi 
                WHERE status_donasi = 'disetujui' 
                GROUP BY YEAR(tanggal_donasi)";
$result_tahunan = $conn->query($sql_tahunan);

// Nama donatur dengan nominal terbesar
$sql_terbesar = "SELECT d.id_donasi, u.name, d.nominal_donasi
                 FROM donasi d 
                 JOIN users u ON d.id_user = u.id
                 WHERE status_donasi = 'disetujui' 
                 ORDER BY d.nominal_donasi DESC 
                 LIMIT 1";

$result_terbesar = $conn->query($sql_terbesar);
$donasi_terbesar = $result_terbesar->fetch_assoc();
// Nama donatur dengan nominal terkecil
$sql_terkecil = "SELECT d.id_donasi, u.name, d.nominal_donasi
                 FROM donasi d 
                 JOIN users u ON d.id_user = u.id
                 WHERE status_donasi = 'disetujui' 
                 LIMIT 1";
$result_terkecil = $conn->query($sql_terkecil);
$donasi_terkecil = $result_terkecil->fetch_assoc();
?>
<body>
    <br>
<div class="h-auto flex items-center justify-center">
  <div class="container mx-auto p-6 bg-white rounded-lg shadow-lg text-center">
    <h1 class="text-3xl font-bold text-black">Selamat Datang!</h1>
    <hr class="my-4">
    
    <!-- Tampilkan Data -->
    <div class="flex flex-wrap gap-4">
      <!-- Total Per Bulan -->
      <div class="bg-white p-6 rounded-lg shadow-lg text-justify flex-1">
        <h3 class="text-xl font-bold">Total Per Bulan</h3>
        <hr>
        <ul class="list-disc ml-4">
          <?php while ($row = $result_bulanan->fetch_assoc()): ?>
            <li>
              <?= htmlspecialchars($row['bulan'], ENT_QUOTES, 'UTF-8'); ?>/<?= htmlspecialchars($row['tahun'], ENT_QUOTES, 'UTF-8'); ?>: 
              Rp <?= number_format($row['total_bulanan'], 0, ',', '.'); ?>
            </li>
          <?php endwhile; ?>
        </ul>

        <!-- Total Per Tahun -->
        <h3 class="text-xl font-bold mt-4">Total Per Tahun</h3>
        <hr>
        <ul class="list-disc ml-4">
          <?php while ($row = $result_tahunan->fetch_assoc()): ?>
            <li>
              <?= htmlspecialchars($row['tahun'], ENT_QUOTES, 'UTF-8'); ?>: 
              Rp <?= number_format($row['total_tahunan'], 0, ',', '.'); ?>
            </li>
          <?php endwhile; ?>
        </ul>
      </div>

      <!-- Donatur dengan Nominal Terbesar -->
      <div class="bg-white p-6 rounded-lg shadow-lg text-justify flex-1">
        <h3 class="text-xl font-bold">Donatur dengan Nominal Terbesar</h3>
        <hr>
        <?php if ($donasi_terbesar): ?>
          <p>Nama: <?= htmlspecialchars($donasi_terbesar['name'], ENT_QUOTES, 'UTF-8'); ?></p>
          <p>Nominal: Rp <?= number_format($donasi_terbesar['nominal_donasi'], 0, ',', '.'); ?></p>
        <?php else: ?>
          <p>Data tidak ditemukan.</p>
        <?php endif; ?>
      </div>

      <!-- Donatur dengan Nominal Terkecil -->
      <div class="bg-white p-6 rounded-lg shadow-lg text-justify flex-1">
        <h3 class="text-xl font-bold">Donatur dengan Nominal Terkecil</h3>
        <hr>
        <?php if ($donasi_terkecil): ?>
          <p>Nama: <?= htmlspecialchars($donasi_terkecil['name'], ENT_QUOTES, 'UTF-8'); ?></p>
          <p>Nominal: Rp <?= number_format($donasi_terkecil['nominal_donasi'], 0, ',', '.'); ?></p>
        <?php else: ?>
          <p>Data tidak ditemukan.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<br>
</body>
