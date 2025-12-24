<?php 
require_once 'Pencarian.php';
class PencarianPengguna extends Pencarian {
    public function __construct($db) {
        parent::__construct($db);
    }

    public function cari($kataKunci) {
        // Perbaikan query SQL
        $stmt = $this->db->prepare("
            SELECT * FROM users 
            WHERE name LIKE ? 
               OR id LIKE ? 
               OR email LIKE ?
               OR username LIKE ? 
               OR phone LIKE ?
        ");

        $kataKunci = "%$kataKunci%"; // Tambahkan wildcard untuk pencarian parsial
        $stmt->bind_param('sssss', $kataKunci, $kataKunci, $kataKunci, $kataKunci, $kataKunci); // Bind empat parameter
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function urutkan($kolom, $urutan = 'ASC') {
        // Periksa validitas kolom dan urutan untuk mencegah SQL Injection
        $kolom = in_array($kolom, ['id', 'name', 'email', 'username', 'phone']) ? $kolom : 'id';
        $urutan = strtoupper($urutan) === 'DESC' ? 'DESC' : 'ASC';

        $stmt = $this->db->prepare("SELECT * FROM users ORDER BY $kolom $urutan");
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
