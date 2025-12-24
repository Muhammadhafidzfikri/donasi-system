<?php 
require_once 'Pencarian.php';
class PencarianDonasi extends Pencarian {
    public function __construct($db) {
        parent::__construct($db);
    }

    public function cari($kataKunci) {
        // Query untuk mengambil data lengkap donasi, termasuk nomor telepon dan status donasi
        $query = "
            SELECT 
                donasi.id_donasi, 
                donasi.bukti_transaksi, 
                donasi.metode_pembayaran, 
                users.email AS nama_lengkap, 
                users.name, 
                users.phone, 
                program_donasi.nama_program, 
                donasi.nominal_donasi, 
                donasi.status_donasi
            FROM donasi
            LEFT JOIN users ON donasi.id_user = users.id
            LEFT JOIN program_donasi ON donasi.id_program = program_donasi.id_program
            WHERE donasi.nominal_donasi LIKE ? 
               OR donasi.status_donasi LIKE ?
               OR donasi.metode_pembayaran LIKE ?
               OR users.phone LIKE ?
               OR users.email LIKE ?
               OR users.name LIKE ?
               OR program_donasi.nama_program LIKE ?";
        
        $stmt = $this->db->prepare($query);
        
        if (!$stmt) {
            die("Error in query: " . $this->db->error);
        }
        
        // Tambahkan wildcard untuk pencarian parsial
        $kataKunci = "%$kataKunci%";
        
        // Bind semua parameter
        $stmt->bind_param('sssssss', $kataKunci, $kataKunci, $kataKunci, $kataKunci, $kataKunci, $kataKunci, $kataKunci);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function urutkan($kolom, $urutan = 'ASC') {
        // List of valid columns in the 'donasi' table
        $valid_columns = ['id_donasi', 'id_user', 'id_program', 'nominal_donasi', 'bukti_transaksi', 'metode_pembayaran', 'tanggal_donasi', 'status_donasi'];

        // Check if the provided column name is valid
        if (!in_array($kolom, $valid_columns)) {
            throw new Exception("Invalid column: $kolom for ordering.");
        }

        // Sanitize the ordering direction
        $urutan = strtoupper($urutan);
        if ($urutan !== 'ASC' && $urutan !== 'DESC') {
            throw new Exception("Invalid order direction: $urutan. Use ASC or DESC.");
        }

        // Query for sorting
        $query = "SELECT * FROM donasi ORDER BY $kolom $urutan";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
