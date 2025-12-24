<?php
session_start();
include '../config/db.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php"); // Redirect ke halaman login jika belum login
    exit;
}

// Ambil ID Program Donasi dari URL
if (isset($_GET['id'])) {
    $id_program = $_GET['id'];

    // Query untuk mengambil data program donasi berdasarkan ID
    $sql = "SELECT * FROM program_donasi WHERE id_program = ?";
    $stmt = $conn->prepare($sql);

    // Periksa apakah query berhasil
    if ($stmt === false) {
        die('Error preparing statement: ' . $conn->error);
    }

    $stmt->bind_param("i", $id_program);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika program ditemukan, ambil data program
    if ($result->num_rows > 0) {
        $program = $result->fetch_assoc();
        $virtual_account = $program['virtual_account']; // Virtual account dari program
    } else {
        echo "Program donasi tidak ditemukan.";
        exit;
    }
} else {
    echo "ID Program tidak ditemukan.";
    exit;
}

// Jika form donasi disubmit
if (isset($_POST['donasi'])) {
    $id_user = $_SESSION['user_id'];
    $id_program_donasi = $_POST['id_program'];
    $nominal_donasi = $_POST['nominal'];
    $virtual_account = $_POST['virtual_account'];
    $keterangan = $_POST['keterangan']; // Ambil input keterangan
    $status_donasi = 'pending'; // Status awal adalah pending
    $tanggal_donasi = date('Y-m-d');

    // Tangani pengunggahan file bukti transaksi
    if (isset($_FILES['bukti_transaksi']) && $_FILES['bukti_transaksi']['error'] == 0) {
        $upload_dir = '../uploads/transaksi/';
        $file_name = $_FILES['bukti_transaksi']['name'];
        $file_tmp = $_FILES['bukti_transaksi']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $valid_extensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
        if (in_array($file_ext, $valid_extensions)) {
            $new_file_name = uniqid('bukti_', true) . '.' . $file_ext;

            if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                $stmt = $conn->prepare(
                    "INSERT INTO donasi (id_user, id_program, nominal_donasi, bank_tujuan, status_donasi, tanggal_donasi, bukti_transaksi, keterangan)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param(
                    "iiisssss",
                    $id_user,
                    $id_program_donasi,
                    $nominal_donasi,
                    $virtual_account,
                    $status_donasi,
                    $tanggal_donasi,
                    $new_file_name,
                    $keterangan
                );
                $stmt->execute();

                echo "Donasi berhasil ditambahkan. Menunggu verifikasi admin.";
            } else {
                echo "Terjadi kesalahan saat mengunggah bukti transaksi.";
            }
        } else {
            echo "Ekstensi file tidak valid. Silakan unggah gambar atau PDF.";
        }
    } else {
        echo "File bukti transaksi belum diunggah.";
    }
}
?>
<?php include '../user/user_header.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ALZA el ROHMAH - Yayasan Anak Yatim dan Dhuafa. Membantu menciptakan masa depan yang lebih baik bagi anak-anak yang membutuhkan.">
    <meta name="keywords" content="donasi, yayasan anak yatim, dhuafa, bantuan sosial, peduli sesama, ALZA el ROHMAH, anak yatim piatu">
    <meta name="author" content="ALZA el ROHMAH">
    <title>ALZA el ROHMAH: Peduli Anak Yatim dan Dhuafa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .hidden {
            display: none;
        }
        .fade-in {
            opacity: 0;
            animation: fadeIn 2s forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }
    </style>  
</head>
<body>

    <div class="container mx-auto px-4 mt-8">
    <div class="bg-white p-6 rounded-lg shadow-md md:col-span-3">
        <h1 class="text-3xl font-bold mb-6 text-center">Buat Donasi</h1>

        <form action="buat_donasi.php?id=<?= $id_program ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_program" value="<?= $id_program ?>">

            <label for="nominal" class="block text-sm font-medium text-gray-700">Pilih Nominal Donasi</label>
            <select name="nominal" required class="block w-full mt-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                <option value="5000">Rp 5.000</option>
                <option value="10000">Rp 10.000</option>
                <option value="25000">Rp 25.000</option>
                <option value="50000">Rp 50.000</option>
            </select>

            <label for="virtual_account" class="block text-sm font-medium text-gray-700 mt-4">Virtual Account</label>
            <input type="text" name="virtual_account" value="<?= $virtual_account ?>" class="block w-full mt-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm" readonly>

            <label for="bukti_transaksi" class="block text-sm font-medium text-gray-700 mt-4">Bukti Transaksi</label>
            <input type="file" name="bukti_transaksi" accept="image/*,application/pdf" required class="block w-full mt-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm">
            <label for="keterangan" class="block text-sm font-medium text-gray-700 mt-4">Harapan dan Doa</label>
            <textarea name="keterangan" rows="4" class="block w-full mt-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm"></textarea>

            <div class="flex justify-end">
            <button type="submit" name="donasi" class="mt-6 bg-green-600 text-white px-4 py-2 rounded-full">Donasi</button>
    </div>
        </form>
       
    </div>
    <div id="message" class="bg-white shadow-md rounded-lg p-4 hidden"></div>

<?php
// Contoh logika untuk menampilkan pesan
$uploadSuccess = true; // Ganti dengan logika upload Anda
$validExtension = true; // Ganti dengan logika validasi ekstensi
$fileUploaded = true; // Ganti dengan logika pengecekan file

if ($fileUploaded) {
    if ($validExtension) {
        if ($uploadSuccess) {
            echo "<script>document.getElementById('message').innerText = 'Donasi berhasil ditambahkan. Menunggu verifikasi admin.';</script>";
        } else {
            echo "<script>document.getElementById('message').innerText = 'Terjadi kesalahan saat mengunggah bukti transaksi.';</script>";
        }
    } else {
        echo "<script>document.getElementById('message').innerText = 'Ekstensi file tidak valid. Silakan unggah gambar atau PDF.';</script>";
    }
} else {
    echo "<script>document.getElementById('message').innerText = 'File bukti transaksi belum diunggah.';</script>";
}
?>

<script>
    // Menampilkan pesan setelah 1 detik
    setTimeout(function() {
        const messageDiv = document.getElementById('message');
        messageDiv.classList.remove('hidden');
        messageDiv.classList.add('fade-in');
    }, 1000);
</script>
</body>
</html>
