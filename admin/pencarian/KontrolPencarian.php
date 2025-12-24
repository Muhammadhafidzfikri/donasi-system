<?php
session_start();
require_once '../../config/db.php';
require_once 'PencarianDonasi.php';
require_once 'PencarianPengguna.php';
require_once 'PencarianProgram.php';
// Periksa apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../login.php");
    exit();
}


$hasil = [];
$jenisPencarian = isset($_GET['jenisPencarian']) ? $_GET['jenisPencarian'] : '';
$kataKunci = isset($_GET['kataKunci']) ? $_GET['kataKunci'] : '';
$kolom = isset($_GET['kolom']) ? $_GET['kolom'] : 'id_donasi'; // Default to valid column
$urutan = isset($_GET['urutan']) ? $_GET['urutan'] : 'ASC';

switch ($jenisPencarian) {
    case 'donasi':
        $pencarianDonasi = new PencarianDonasi($conn);
        $hasil = $pencarianDonasi->cari($kataKunci);

        if ($kolom && $urutan) {
            usort($hasil, function ($a, $b) use ($kolom, $urutan) {
                return $urutan === 'ASC' 
                    ? $a[$kolom] <=> $b[$kolom]
                    : $b[$kolom] <=> $a[$kolom];
            });
        }
        break;

    case 'pengguna':
        $pencarianPengguna = new PencarianPengguna($conn);
        $hasil = $pencarianPengguna->cari($kataKunci);
        break;
        
    case 'program':
            $pencarianProgram = new PencarianProgram($conn);
            $hasil = $pencarianProgram->cari($kataKunci);
        
            // Tambahkan debug untuk memeriksa hasil query
            if (empty($hasil)) {
                echo "Tidak ada hasil ditemukan untuk program.";
            }
            break;
        


    default:
        break;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Data</title>
    <!-- Link Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/pencarian.css">
</head>
<body>
<?php require_once 'header_admin.php';?>
<div class="md:ml-64">
<main class="p-6">
    <div class="container mt-5">
        <!-- Card Wrapper -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Pencarian Data</h5>
            </div>
            <div class="card-body">
                <!-- Form Pencarian -->
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-4">
                        <label for="jenisPencarian" class="form-label">Cari Berdasarkan</label>
                        <select name="jenisPencarian" id="jenisPencarian" class="form-select">
                            <option value="pengguna">Pengguna</option>
                            <option value="program">Program Donasi</option>
                            <option value="donasi">Donasi</option>

                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="kataKunci" class="form-label">Kata Kunci</label>
                        <input type="text" name="kataKunci" id="kataKunci" class="form-control" placeholder="Masukkan kata kunci...">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">Cari</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php if ($jenisPencarian === 'donasi') : ?>
    <div class="card my-3">
        <div class="card-header bg-primary text-white text-center">
            <h5>Hasil Pencarian Donasi</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <div class="table-container">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>ID Donasi</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Nomor Telepon</th>
                                <th>Nama Program</th>
                                <th>Nominal</th>
                                <th>Metode Pembayaran</th>
                                <th>Status Donasi</th>
                                <th>Bukti Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($hasil)) : ?>
                                <?php foreach ($hasil as $data) : ?>
                                    <tr>
                                        <td><?php echo $data['id_donasi'] ?? ''; ?></td>
                                        <td><?php echo $data['name'] ?? 'Tidak Ada'; ?></td>
                                        <td><?php echo $data['nama_lengkap'] ?? 'Tidak Ada'; ?></td>
                                        <td><?php echo $data['phone'] ?? 'Tidak Ada'; ?></td>
                                        <td><?php echo $data['nama_program'] ?? 'Tidak Ada'; ?></td>
                                        <td><?php echo $data['nominal_donasi'] ?? 'Tidak Ada'; ?></td>
                                        <td><?php echo $data['metode_pembayaran'] ?? 'Tidak Ada'; ?></td>
                                        <td><?php echo $data['status_donasi'] ?? 'Tidak Ada'; ?></td>
                                        <td>
    <?php if (!empty($data['bukti_transaksi'])): ?>

            <a href="../../uploads/transaksi/<?= htmlspecialchars($data['bukti_transaksi']) ?>" target="_blank">Lihat Bukti Transfer</a>
    <?php else: ?>
        Tidak ada bukti transfer
    <?php endif; ?>
</td>

                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr><td colspan="7" class="text-center">Tidak ada data ditemukan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php elseif ($jenisPencarian === 'pengguna') : ?>
    <div class="card my-3">
        <div class="card-header bg-success text-white text-center">
            <h5>Hasil Pencarian Pengguna</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <div class="table-container">
                    <table class="table table-bordered table-hover">
                        <thead class="table-success text-center">
                            <tr>
                                <th>ID Pengguna</th>
                                <th>Nama Pengguna</th>
                                <th>Email</th>
                                <th>Username</th>
                                <th>Nomor Telepon</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($hasil)) : ?>
                                <?php foreach ($hasil as $data) : ?>
                                    <tr>
                                        <td><?php echo $data['id'] ?? ''; ?></td>
                                        <td><?php echo $data['name'] ?? ''; ?></td>
                                        <td><?php echo $data['email'] ?? ''; ?></td>
                                        <td><?php echo $data['username'] ?? ''; ?></td>
                                        <td><?php echo $data['phone'] ?? 'Tidak Ada'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr><td colspan="4" class="text-center">Tidak ada data ditemukan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php elseif ($jenisPencarian === 'program') : ?>
    <div class="card my-3">
        <div class="card-header bg-info text-white text-center">
            <h5>Hasil Pencarian Program</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <div class="table-container">
                    <table class="table table-bordered table-hover">
                        <thead class="table-info text-center">
                            <tr>
                                <th>ID Program</th>
                                <th>Nama Program</th>
                                <th>Keterangan</th>
                                <th>Tanggal Dibuat</th>
                                <th>Tanggal Selesai</th>
                                <th>Status Program</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($hasil)) : ?>
                                <?php foreach ($hasil as $data) : ?>
                                    <tr>
                                        <td><?php echo $data['id_program'] ?? ''; ?></td>
                                        <td><?php echo $data['nama_program'] ?? 'Tidak Ada'; ?></td>
                                        <td><?php echo $data['keterangan'] ?? 'Tidak Ada'; ?></td>
                                        <td><?php echo $data['tanggal_dibuat'] ?? 'Tidak Ada'; ?></td>
                                        <td><?php echo $data['tanggal_selesai'] ?? 'Tidak Ada'; ?></td>
                                        <td><?php echo $data['status_program'] ?? 'Tidak Ada'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr><td colspan="6" class="text-center">Tidak ada data ditemukan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
<?php else : ?>

    <div class="card my-3">
        <div class="card-body">
            <p class="text-muted text-center">Pilih jenis pencarian untuk melihat hasil.</p>
        </div>
    </div>
<?php endif; ?>
<!-- Tambahkan Tombol Ekspor -->
<form method="POST" action="export.php">
    <input type="hidden" name="jenisPencarian" value="<?php echo $jenisPencarian; ?>">
    <input type="hidden" name="kataKunci" value="<?php echo $kataKunci; ?>">
    <input type="hidden" name="kolom" value="<?php echo $kolom; ?>">
    <input type="hidden" name="urutan" value="<?php echo $urutan; ?>">
    <a href="../admin_dashboard.php" class="btn btn-danger">Kembali</a>
    <button type="submit" name="exportExcel" class="btn btn-success">Ekspor ke Excel</button>
</form>


</main>
</div>
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
