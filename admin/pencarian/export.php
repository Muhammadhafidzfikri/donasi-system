<?php
session_start();
require_once 'PencarianDonasi.php';
require_once 'PencarianPengguna.php';
require_once 'PencarianProgram.php';
require_once '../../config/db.php'; // Include database connection
// Include database connection
require_once '../../vendor/autoload.php'; // Autoload PhpSpreadsheet library
// Periksa apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../login.php");
    exit();
}


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['exportExcel'])) {
        $jenisPencarian = $_POST['jenisPencarian'];
        $kataKunci = $_POST['kataKunci'];
        $kolom = $_POST['kolom'];
        $urutan = $_POST['urutan'];

        // Buat objek Spreadsheet baru
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Menentukan pencarian berdasarkan jenis
        if ($jenisPencarian == 'donasi') {
            $pencarianDonasi = new PencarianDonasi($conn);
            $hasil = $pencarianDonasi->cari($kataKunci);

            // Menambahkan header kolom
            $sheet->setCellValue('A1', 'ID Donasi');
            $sheet->setCellValue('B1', 'Nama Lengkap');
            $sheet->setCellValue('C1', 'Email');
            $sheet->setCellValue('D1', 'Nomor Telepon');
            $sheet->setCellValue('E1', 'Nama Program');
            $sheet->setCellValue('F1', 'Nominal');
            $sheet->setCellValue('G1', 'Metode Pembayaran');
            $sheet->setCellValue('H1', 'Status Donasi');

            // Mengisi data dari hasil pencarian
            $row = 2; // Mulai dari baris kedua setelah header
            foreach ($hasil as $data) {
                $sheet->setCellValue('A' . $row, $data['id_donasi']);
                $sheet->setCellValue('B' . $row, $data['name']);
                $sheet->setCellValue('C' . $row, $data['nama_lengkap']);
                $sheet->setCellValue('D' . $row, $data['phone']);
                $sheet->setCellValue('E' . $row, $data['nama_program']);
                $sheet->setCellValue('F' . $row, $data['nominal_donasi']);
                $sheet->setCellValue('G' . $row, $data['metode_pembayaran']);
                $sheet->setCellValue('H' . $row, $data['status_donasi']);
                $row++;
                
            }
        } elseif ($jenisPencarian == 'pengguna') {
            $pencarianPengguna = new PencarianPengguna($conn);
            $hasil = $pencarianPengguna->cari($kataKunci);

            // Tambahkan header kolom
            $sheet->setCellValue('A1', 'ID Pengguna');
            $sheet->setCellValue('B1', 'Nama');
            $sheet->setCellValue('C1', 'Email');
            $sheet->setCellValue('D1', 'Username');
            $sheet->setCellValue('E1', 'Nomor Telepon');

            // Isi data
            $row = 2;
            foreach ($hasil as $data) {
                $sheet->setCellValue('A' . $row, $data['id']);
                $sheet->setCellValue('B' . $row, $data['name']);
                $sheet->setCellValue('C' . $row, $data['email']);
                $sheet->setCellValue('D' . $row, $data['username']);
                $sheet->setCellValue('E' . $row, $data['phone']);
                $row++;
            }
        } elseif ($jenisPencarian == 'program') {
            $pencarianProgram = new PencarianProgram($conn);
            $hasil = $pencarianProgram->cari($kataKunci);

            // Tambahkan header kolom
            $sheet->setCellValue('A1', 'ID Program');
            $sheet->setCellValue('B1', 'Nama Program');
            $sheet->setCellValue('C1', 'Keterangan');
            $sheet->setCellValue('D1', 'Tanggal Dibuat');
            $sheet->setCellValue('E1', 'Tanggal Selesai');
            $sheet->setCellValue('F1', 'Status Program');

            // Isi data
            $row = 2;
            foreach ($hasil as $data) {
                $sheet->setCellValue('A' . $row, $data['id_program']);
                $sheet->setCellValue('B' . $row, $data['nama_program']);
                $sheet->setCellValue('C' . $row, $data['keterangan']);
                $sheet->setCellValue('D' . $row, $data['tanggal_dibuat']);
                $sheet->setCellValue('E' . $row, $data['tanggal_selesai']);
                $sheet->setCellValue('F' . $row, $data['status_program']);
                $row++;
            }    
        
        } else {
            die('Jenis pencarian tidak valid.');
        }

               // Set the writer to Excel format
               $writer = new Xlsx($spreadsheet);

               // Download the file
               $filename = $jenisPencarian . '_' . date('Y-m-d_H-i-s') . '.xlsx';

               header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
               header('Content-Disposition: attachment;filename="' . $filename . '"');
               header('Cache-Control: max-age=0');
               
               // Write the file to output
               try {
                $writer->save('php://output');
            } catch (Exception $e) {
                die('Error generating Excel file: ' . $e->getMessage());
            }
            
       }
    }
?>
