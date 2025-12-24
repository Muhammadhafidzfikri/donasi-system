
<?php
session_start();
include '../admin/header_side.php'; ?>
<head>
    <style>
        html, body {
            height: 100%; /* Memastikan html dan body mengisi seluruh tinggi layar */
            margin: 0; /* Menghapus margin default */
            padding: 0; /* Menghapus padding default */
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-image: url("../assets/images/background.png");
            background-size: cover;
            background-position: center;
        }
       
    </style>
</head>
<body>
<div class="flex-1 p-6">
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Program</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-6">
        <form method="POST" action="../create/create_program.php" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-lg">
            <h1 class="text-3xl font-bold mb-6">Buat Program Baru</h1>
            <div class="mb-4">
                <label for="nama_program" class="block text-sm font-medium text-gray-700">Nama Program:</label>
                <input type="text" name="nama_program" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-teal-500">
            </div>

            <div class="mb-4">
                <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan:</label>
                <textarea name="keterangan" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-teal-500"></textarea>
            </div>

            <div class="mb-4">
                <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700">Tanggal Mulai:</label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-teal-500">
            </div>

            <div class="mb-4">
                <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700">Tanggal Selesai:</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-teal-500">
            </div>
            
            <div class="mb-4">
                <label for="virtual_account" class="block text-sm font-medium text-gray-700">Virtual Account:</label>
                <input type="number" name="virtual_account" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-teal-500">
            </div>

            <div class="mb-4">
                <label for="nominal_goals" class="block text-sm font-medium text-gray-700">Nominal Goals:</label>
                <input type="number" name="nominal_goals" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-teal-500">
            </div>

            <div class="mb-4">
                <label for="foto" class="block text-sm font-medium text-gray-700">Unggah Foto Program:</label>
                <input type="file" name="foto" accept="image/*" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-teal-500">
            </div>

            <button type="submit" class="w-full bg-teal-500 text-white font-bold py-2 px-4 rounded-md hover:bg-teal-600">Buat Program</button>
        </form>
    </div>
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
