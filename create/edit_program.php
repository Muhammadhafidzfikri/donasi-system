<?php 
include '../config/auth.php';
include '../config/db.php';
if (!defined('DASHBOARD_INCLUDED')) {
    include 'header_side.php';
}

// Validasi ID dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid atau tidak ditemukan.");
}
$id_program = (int)$_GET['id'];

// Ambil data program berdasarkan ID
$sql = "SELECT * FROM program_donasi WHERE id_program = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Kesalahan dalam query: " . $conn->error);
}
$stmt->bind_param("i", $id_program);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Program dengan ID tersebut tidak ditemukan.");
}
$program = $result->fetch_assoc();

// Update data program jika ada permintaan POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_program = $_POST['nama_program'];
    $keterangan = $_POST['keterangan'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];

 // Validasi tanggal
 if ($tanggal_mulai < $tanggal_dibuat) {
    echo "Tanggal mulai tidak boleh lebih awal dari tanggal hari ini.";
    exit();
}
if ($tanggal_selesai <= $tanggal_mulai) {
    echo "Tanggal selesai harus lebih besar dari tanggal mulai.";
    exit();
}

// Proses upload foto jika ada file yang diupload
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    // Tentukan direktori tujuan untuk upload foto
    $upload_dir = '../uploads/';
    $file_name = $_FILES['foto']['name'];
    $file_tmp = $_FILES['foto']['tmp_name'];
    $file_size = $_FILES['foto']['size'];
    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);

    // Validasi ekstensi file
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array(strtolower($file_ext), $allowed_extensions)) {
        die("Hanya file gambar (jpg, jpeg, png, gif) yang diperbolehkan.");
    }

    // Validasi ukuran file (misalnya maksimal 2MB)
    if ($file_size > 2 * 1024 * 1024) {
        die("Ukuran file terlalu besar. Maksimal 2MB.");
    }

    // Generate nama file baru untuk mencegah duplikasi
    $new_file_name = uniqid() . '.' . $file_ext;

    // Pindahkan file ke direktori upload
    if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
        // Hapus foto lama jika ada
        if ($program['foto'] && file_exists($upload_dir . $program['foto'])) {
            unlink($upload_dir . $program['foto']);
        }

        // Update nama file foto di database
        $foto = $new_file_name;
    } else {
        die("Terjadi kesalahan saat meng-upload foto.");
    }
} else {
    // Jika tidak ada foto yang diupload, gunakan foto lama
    $foto = $program['foto'];
}

// Update data program ke database
$sql = "UPDATE program_donasi SET nama_program = ?, keterangan = ?, tanggal_mulai = ?, tanggal_selesai = ?, foto = ? WHERE id_program = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Kesalahan dalam query: " . $conn->error);
}
$stmt->bind_param("sssssi", $nama_program, $keterangan, $tanggal_mulai, $tanggal_selesai, $foto, $id_program);

if ($stmt->execute()) {
    echo "Program berhasil diperbarui.";
    header("Location: list_program.php");
    exit;
} else {
    echo "Terjadi kesalahan: " . $stmt->error;
}

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Program Donasi</title>
    <style>
        html, body {
            height: 100%; /* Memastikan html dan body mengisi seluruh tinggi layar */
            margin: 0; /* Menghapus margin default */
            padding: 0; /* Menghapus padding default */
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-image: url("../assets/images/back_dash.png");
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body>
    <br>
<div style="max-width: 700px; margin: auto; font-family: Arial, sans-serif; border: 1px solid #ddd; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); background-color: #f9f9f9;">
    <form method="POST" enctype="multipart/form-data" style="max-width: 600px; margin: auto;">
    <h3 class="text-2xl font-bold text-center text-black-800 ">Edit Program Donasi</h3>
    <hr> 
    <br>
        <div style="margin-bottom: 15px;">
            <label for="nama_program" style="display: block; font-weight: bold; margin-bottom: 5px;">Nama Program:</label>
            <input type="text" id="nama_program" name="nama_program" value="<?php echo htmlspecialchars($program['nama_program']); ?>" required 
                   style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="keterangan" style="display: block; font-weight: bold; margin-bottom: 5px;">Keterangan:</label>
            <textarea id="keterangan" name="keterangan" required 
                      style="width: 100%; padding: 8px; box-sizing: border-box; height: 100px;"><?php echo htmlspecialchars($program['keterangan']); ?></textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="tanggal_mulai" style="display: block; font-weight: bold; margin-bottom: 5px;">Tanggal Mulai:</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="<?php echo htmlspecialchars($program['tanggal_mulai']); ?>" required 
                   style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="tanggal_selesai" style="display: block; font-weight: bold; margin-bottom: 5px;">Tanggal Selesai:</label>
            <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="<?php echo htmlspecialchars($program['tanggal_selesai']); ?>" required 
                   style="width: 100%; padding: 8px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="foto" style="display: block; font-weight: bold; margin-bottom: 5px;">Foto Program:</label>
            <input type="file" id="foto" name="foto" accept="image/*" 
                   style="width: 100%; padding: 8px; box-sizing: border-box;">

            <!-- Menampilkan foto yang ada sebelumnya -->
            <?php if ($program['foto']): ?>
                <div style="margin-top: 10px; text-align: center;">
                    <img src="../uploads/<?php echo htmlspecialchars($program['foto']); ?>" alt="Foto Program" width="100" style="border: 1px solid #ccc; padding: 5px;">
                </div>
            <?php endif; ?>
        </div>

        <div style="text-align: center;">
            <button type="submit" style="background-color: #4CAF50; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px;">Simpan Perubahan</button>
        </div>
    </form>
</div>

   

<script>
    // Set tanggal minimum untuk input tanggal
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggal_mulai').setAttribute('min', today);
    document.getElementById('tanggal_selesai').setAttribute('min', today);

    // Update tanggal selesai agar selalu lebih besar dari tanggal mulai
    document.getElementById('tanggal_mulai').addEventListener('change', function () {
        const tanggalMulai = this.value;
        document.getElementById('tanggal_selesai').setAttribute('min', tanggalMulai);
    });
</script>

</body>
</html>
