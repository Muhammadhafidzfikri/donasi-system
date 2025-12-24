<?php

include '../config/db.php';
// Periksa apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];
$sql = "SELECT * FROM admin WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if (!$admin) {
    echo "admin tidak ditemukan.";
    exit();
}

// Simpan data ke variabel untuk digunakan di halaman
$admin_username = $admin['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }

        /* Sidebar Styling */
        #sidebar {
            transition: transform 0.3s ease-in-out;
        }
        #sidebar.hidden {
            transform: translateX(-100%);
        }

        /* Overlay for mobile */
        #overlay {
            background-color: rgba(0, 0, 0, 0.5);
            position: fixed;
            inset: 0;
            z-index: 10;
            display: none;
        }
        #overlay.active {
            display: block;
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Sidebar -->
    <div id="sidebar" class="fixed top-0 left-0 h-full w-64 bg-green-600 text-white shadow-lg z-20 md:block">
    <div class="flex flex-col items-center py-6 bg-green-700">
            <img src="../assets/images/logo.jpg" alt="Admin Profile" class="w-16 h-16 rounded-full mb-3">
            <h2 class="text-lg font-bold"><?= htmlspecialchars($admin_username) ?></h2>

        </div>
        <div class="flex items-center justify-between px-6 py-4 bg-green-700">
            <h2 class="text-2xl font-bold">Menu</h2>
            <button id="close-sidebar" class="text-white focus:outline-none md:hidden">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="mt-4">
            <a href="admin_dashboard.php" class="block px-6 py-3 hover:bg-green-700"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard</a>
            <a href="buat_program_donasi.php" class="block px-6 py-3 hover:bg-green-700"><i class="fas fa-plus-circle mr-2"></i>Buat Program Donasi</a>
            <a href="../create/list_program.php" class="block px-6 py-3 hover:bg-green-700"><i class="fas fa-list-ul mr-2"></i>List Program Donasi</a>

            <a href="pencarian/KontrolPencarian.php" class="block px-6 py-3 hover:bg-green-700"><i class="fas fa-search mr-2"></i>Cari Data</a>
            <a href="../logout.php" class="block px-6 py-3 hover:bg-green-700"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
        </nav>
    </div>

    <!-- Overlay for Mobile -->
    <div id="overlay"></div>

    <!-- Main Content -->
    <div class="md:ml-64">
        <header class="bg-green-600 text-white w-full flex items-center justify-between px-6 py-4 shadow-lg">
            <button id="menu-toggle" class="md:hidden text-white focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>
            <h2 class="text-2xl font-bold">Admin Dashboard</h2>
        </header>
        
    </div>

<script>
    const menuToggle = document.getElementById('menu-toggle');
    const closeSidebar = document.getElementById('close-sidebar');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    menuToggle.addEventListener('click', () => {
        sidebar.classList.toggle('hidden');
        overlay.classList.toggle('hidden');
    });

    closeSidebar.addEventListener('click', () => {
        sidebar.classList.add('hidden');
        overlay.classList.add('hidden');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.add('hidden');
        overlay.classList.add('hidden');
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            sidebar.classList.remove('hidden');
            overlay.classList.add('hidden');
        } else {
            sidebar.classList.add('hidden');
        }
    });
</script>
</body>
</html>


