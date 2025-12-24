<?php
include '../config/db.php';
include '../config/auth.php';

// Pastikan ID ada dan valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid.");
}

$id = $_GET['id'];

// Periksa apakah program dengan ID tersebut ada di database
$sql_check = "SELECT * FROM program_donasi WHERE id_program = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("i", $id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows == 0) {
    die("Program dengan ID tersebut tidak ditemukan.");
}

// Hapus program jika ditemukan
$sql = "DELETE FROM program_donasi WHERE id_program = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "Program berhasil dihapus.";
        header("Location: list_program.php");
        exit;
    } else {
        echo "Program tidak ditemukan atau tidak ada yang terhapus.";
    }
} else {
    echo "Terjadi kesalahan: " . $stmt->error;
}
?>
<?php include 'header_side.php'; ?>