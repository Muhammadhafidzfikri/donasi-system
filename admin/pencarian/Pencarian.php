<?php
// Kelas dasar fitur pencarian
class Pencarian {
    protected $db; // Koneksi database
    public function __construct($db) {
    $this->db = $db;
    }
    // Fungsi mencari data
    public function cari($kataKunci) {
    return [];
    }
    // Fungsi menyortir data
    public function urutkan($kolom, $urutan = 'ASC') {
    return [];
    }
}
?>
