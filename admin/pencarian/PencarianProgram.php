<?php
require_once 'Pencarian.php';
class PencarianProgram extends Pencarian {
    public function __construct($db) {
        parent::__construct($db);
    }

    public function cari($kataKunci) {
        // Query SQL dengan placeholder sesuai jumlah parameter
        $stmt = $this->db->prepare("
            SELECT id_program, nama_program, keterangan, tanggal_dibuat, tanggal_selesai, 
                   CASE 
                       WHEN status = 1 THEN 'Aktif'
                       ELSE 'Tidak Aktif'
                   END AS status_program
            FROM program_donasi
            WHERE nama_program LIKE ? 
               OR keterangan LIKE ? 
               OR tanggal_dibuat LIKE ? 
               OR tanggal_selesai LIKE ? 
               OR status LIKE ?
        ");
    
        // Tambahkan wildcard untuk pencarian parsial
        $kataKunci = "%$kataKunci%";
    
        // Bind lima parameter
        $stmt->bind_param('sssss', $kataKunci, $kataKunci, $kataKunci, $kataKunci, $kataKunci);
    
        if ($stmt->execute()) {
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } else {
            // Tangani error eksekusi query
            echo "Error executing search query: " . $stmt->error;
            return [];
        }
    }
    

    public function urutkan($kolom, $urutan = 'ASC') {
        // Daftar kolom yang valid untuk mencegah SQL Injection
        $valid_columns = [
            'id_program' => 'id_program',
            'nama_program' => 'nama_program',
            'tanggal_dibuat' => 'tanggal_dibuat',
            'tanggal_selesai' => 'tanggal_selesai',
            'status_program' => 'status'
        ];

        // Validasi nama kolom
        if (!isset($valid_columns[$kolom])) {
            echo "Invalid column for ordering: " . htmlspecialchars($kolom);
            return [];
        }

        // Validasi arah pengurutan
        $urutan = strtoupper($urutan);
        if ($urutan !== 'ASC' && $urutan !== 'DESC') {
            echo "Invalid order direction. Use ASC or DESC.";
            return [];
        }

        // Query SQL untuk pengurutan
        $query = "SELECT id_program, nama_program, keterangan, tanggal_dibuat, tanggal_selesai, 
                         CASE 
                        WHEN status = 1 THEN 'Aktif'
                        ELSE 'Tidak Aktif'
                         END AS status
                  FROM program_donasi
                  ORDER BY $valid_columns[$kolom] $urutan";
        $stmt = $this->db->prepare($query);
        
        if ($stmt->execute()) {
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } else {
            echo "Error executing sort query: " . $stmt->error;
            return [];
        }
    }
}
?>
