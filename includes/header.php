<?php
// Periksa login dan logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Periksa status login pengguna
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? htmlspecialchars($_SESSION['user_name']) : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALZA el ROHMAH</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-roboto bg-gray-100">
<header class="bg-white shadow-md transition-all duration-300">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
        <img src="./assets/images/logohead.png" alt="logo" class="h-10" width="150" height="50">
        <div class="md:hidden">
            <button id="menuButton" class="text-gray-700 focus:outline-none">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <nav id="navMenu" class="hidden md:flex items-center space-x-4">   
            <a href="./index.php" class="text-gray-700 hover:text-green-500 hover:underline">Home</a>
            <a href="./program_donasi.php" class="text-gray-700 hover:text-green-500 hover:underline">Donasi</a>
            <a href="./about.php" class="text-gray-700 hover:text-green-500 hover:underline">About</a>

            <?php if ($is_logged_in): ?>
                <a href="./user/user_dashboard.php" class="text-gray-700 hover:text-green-500 hover:underline">Dashboard</a>
                <div class="relative">
                    <button id="profileButton" class="profile-button flex items-center bg-green-500 text-white px-3 py-1.5 rounded-full hover:opacity-90">
                        <img src="https://storage.googleapis.com/a1aa/image/atMAKXk6e6x3YiCISSVQGScPVe8P92tn7olRuYZl62etf0PPB.jpg" alt="User  profile" class="w-8 h-8 rounded-full mr-2">
                        <span><?php echo $user_name; ?></span>
                    </button>
                    <div id="profileDropdown" class="profile-dropdown absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg py-2 hidden">
                        <p class="px-4 py-2 text-gray-700">Name: <?php echo $user_name; ?></p>
                        <button class="px-4 py-2 w-full text-gray-700 hover:bg-green-100 flex items-center" onclick="window.location.href='./user/profile.php'">
                            <span class="mr-2">View My Profile</span>
                            <i class="fas fa-user"></i>
                        </button>
                        <button class="px-4 py-2 w-full text-gray-700 hover:bg-green-100 flex items-center" onclick="window.location.href='./logout.php'">
                            <span class="mr-2">Logout</span>
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </div>
                </div>
            <?php else: ?>
                <a class="bg-green-500 text-white px-4 py-2 rounded transition-all duration-300 transform hover:scale-110 hover:opacity-90" href="./register.php">Daftar/Masuk</a>
            <?php endif; ?>
        </nav>
    </div>
    <!-- Menu Mobile -->
    <div class="md:hidden">
        <nav id="mobileMenu" class="flex flex-col items-center space-y-4 py-4 hidden">
            <a href="./index.php" class="text-gray-700 hover:text-green- 500 hover:underline">Home</a>
            <a href="./program_donasi.php" class="text-gray-700 hover:text-green-500 hover:underline">Donasi</a>
            <a href="./about.php" class="text-gray-700 hover:text-green-500 hover:underline">About</a>
            <?php if ($is_logged_in): ?>
                <a href="./user/user_dashboard.php" class="text-gray-700 hover:text-green-500 hover:underline">Dashboard</a>
                <div class="relative">
                    <button id="mobileProfileButton" class="flex items-center bg-green-500 text-white px-3 py-1.5 rounded-full transition-all duration-300 transform hover:scale-110 hover:opacity-90">
                        <img src="https://storage.googleapis.com/a1aa/image/atMAKXk6e6x3YiCISSVQGScPVe8P92tn7olRuYZl62etf0PPB.jpg" alt="User  profile" class="w-8 h-8 rounded-full mr-2">
                        <span><?php echo $user_name; ?></span>
                    </button>
                    <div id="mobileProfileDropdown" class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg py-2 hidden">
                        <p class="px-4 py-2 text-gray-700">Name: <?php echo $user_name; ?></p>
                        <button class="px-4 py-2 w-full text-gray-700 hover:bg-green-100 flex items-center" onclick="window.location.href='./user/profile.php'">
                            <span class="mr-2">View My Profile</span>
                            <i class="fas fa-user"></i>
                        </button>
                        <button class="px-4 py-2 w-full text-gray-700 hover:bg-green-100 flex items-center" onclick="window.location.href='./logout.php'">
                            <span class="mr-2">Logout</span>
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </div>
                </div>
            <?php else: ?>
                <a class="bg-green-500 text-white px-4 py-2 rounded transition-all duration-300 transform hover:scale-110 hover:opacity-90" href="./register.php">Daftar/Masuk</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<script>
    // Menu navigasi untuk mobile
    const menuButton = document.getElementById('menuButton');
    const mobileMenu = document.getElementById('mobileMenu');
    if (menuButton && mobileMenu) {
        menuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Dropdown profile untuk user login
    const profileButton = document.getElementById('profileButton');
    const profileDropdown = document.getElementById('profileDropdown');
    if (profileButton && profileDropdown) {
        profileButton.addEventListener('click', () => {
            profileDropdown.classList.toggle('hidden');
        });
    }

    // Dropdown profile untuk mobile
    const mobileProfileButton = document.getElementById('mobileProfileButton');
    const mobileProfileDropdown = document.getElementById('mobileProfileDropdown');
    if (mobileProfileButton && mobileProfileDropdown) {
        mobileProfileButton.addEventListener('click', () => {
            mobileProfileDropdown.classList.toggle('hidden');
        });
    }
</script>
</body>
</html>