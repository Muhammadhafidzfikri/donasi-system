<?php
include '../config/auth.php';
?>

<!-- header_sidebar.php -->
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
        #mobile-menu {
            transition: max-height 0.3s ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-green-600 text-white w-full flex items-center justify-between px-6 py-4 shadow-lg">
        <div class="flex items-center">
            <h2 class="text-2xl font-bold">Admin Dashboard</h2>
        </div>
        <button id="menu-toggle" 
                class="md:hidden text-white focus:outline-none" 
                aria-label="Toggle navigation">
            <i class="fas fa-bars text-2xl"></i>
        </button>
        <!-- Desktop Navigation -->
        <nav class="hidden md:flex space-x-6">
            <a href="../admin/admin_dashboard.php" class="text-white hover:text-gray-200 font-medium"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard</a>
            <a href="../admin/buat_program_donasi.php" class="text-white hover:text-gray-200 font-medium"><i class="fas fa-users mr-2"></i>Buat Program Donasi</a>
            <a href="../admin/view_list.php" class="text-white hover:text-gray-200 font-medium"><i class="fas fa-chart-line mr-2"></i>All List</a>
            <a href="#" class="text-white hover:text-gray-200 font-medium"><i class="fas fa-cogs mr-2"></i>Settings</a>
            <a href="#" class="text-white hover:text-gray-200 font-medium"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
        </nav>
    </header>

    <!-- Mobile Navigation -->
    <div id="mobile-menu" class="md:hidden bg-green-600 overflow-hidden max-h-0">
        <nav class="flex flex-col space-y-2 px-6 py-4">
            <a href="../admin/admin_dashboard.php" class="text-white hover:bg-green-700 px-4 py-2 rounded-lg"><i class="fas fa-tachometer-alt mr-2"></i>Dashboard</a>
            <a href="../admin/buat_program_donasi.php" class="text-white hover:bg-green-700 px-4 py-2 rounded-lg"><i class="fas fa-users mr-2"></i>Buat Program Donasi</a>
            <a href="../admin/view_list.php" class="text-white hover:bg-green-700 px-4 py-2 rounded-lg"><i class="fas fa-chart-line mr-2"></i>All List</a>
            <a href="#" class="text-white hover:bg-green-700 px-4 py-2 rounded-lg"><i class="fas fa-cogs mr-2"></i>Settings</a>
            <a href="#" class="text-white hover:bg-green-700 px-4 py-2 rounded-lg"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
        </nav>
    </div>

    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        
        menuToggle.addEventListener('click', () => {
            if (mobileMenu.classList.contains('max-h-0')) {
                mobileMenu.classList.remove('max-h-0');
                mobileMenu.classList.add('max-h-screen');
            } else {
                mobileMenu.classList.add('max-h-0');
                mobileMenu.classList.remove('max-h-screen');
            }
        });
    </script>
</body>
</html>
