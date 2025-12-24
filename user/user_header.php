<?php

if (!isset($_SESSION['user_id'])) {
    header("Location: ./login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "Pengguna tidak ditemukan.";
    exit();
}

// Simpan data ke variabel untuk digunakan di halaman
$user_name = $_SESSION['user_name'];
$user_name = $user['name'];
$user_phone = $user['phone'];
$user_username = $user['username']; 

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>ALZA el ROHMAH: Peduli Anak Yatim dan Dhuafa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
</head>

<body class="font-roboto bg-gray-100">

<header class="bg-white shadow-md transition-all duration-300">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
        <img alt="logo" class="h-10" height="50" src="../assets/images/logohead.png" width="150"/>
        <div class="md:hidden">
            <button class="text-gray-700 focus:outline-none" id="menuButton">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <nav class="hidden md:flex items-center space-x-4" id="navMenu">
            <a class="text-gray-700 transition-all duration-300 transform hover:text-green-500 hover:scale-105 hover:underline hover:underline-offset-4 hover:decoration-2" href="user_dashboard.php">Dashboard</a>
            <a class="text-gray-700 transition-all duration-300 transform hover:text-green-500 hover:scale-105 hover:underline hover:underline-offset-4 hover:decoration-2" href="../index.php">Home</a>
            <a class="text-gray-700 transition-all duration-300 transform hover:text-green-500 hover:scale-105 hover:underline hover:underline-offset-4 hover:decoration-2" href="../program_donasi.php">Donasi</a>
            <a class="text-gray-700 transition-all duration-300 transform hover:text-green-500 hover:scale-105 hover:underline hover:underline-offset-4 hover:decoration-2" href="../about.php">About</a>

            <div class="relative">
                <button class="flex items-center bg-green-500 text-white px-3 py-1.5 rounded-full transition-all duration-300 transform hover:scale-110 hover:opacity-90" id="profileButton">
                    <img alt="User  profile picture" class="w-8 h-8 rounded-full mr-2" height="32" src="https://storage.googleapis.com/a1aa/image/atMAKXk6e6x3YiCISSVQGScPVe8P92tn7olRuYZl62etf0PPB.jpg" width="32"/>
                    <span><?php echo htmlspecialchars($user_name); ?></span>
                </button>
                
                <div class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg py-2 hidden" id="profileDropdown">
                    <img alt="User  profile picture" class="w-16 h-16 rounded-full mx-auto mb-2" height="64" src="https://storage.googleapis.com/a1aa/image/atMAKXk6e6x3YiCISSVQGScPVe8P92tn7olRuYZl62etf0PPB.jpg" width="64"/>
                    <p class="px-4 py-2 text-gray-700">Nama Lengkap: <?php echo htmlspecialchars($user_name); ?></p>
                    <p class="px-4 py-2 text-gray-700">Nomor Telepon: <?php echo htmlspecialchars($user_phone); ?></p>
                    <p class="px-4 py-2 text-gray-700">Email: <?php echo htmlspecialchars($user_username); ?></p>
                    <button class="flex items-center px-4 py-2 text-gray-700 hover:bg-green-100 w-full" onclick="window.location.href='profile.php'">
                        <span class="mr-2 text-green-500">View My Profile</span>
                        <i class="fas fa-user text-green-500"></i>
                    </button>
                    <button class="flex items-center px-4 py-2 text-gray- 700 hover:bg-green-100 w-full" onclick="window.location.href='../logout.php'">
                        <span class="mr-2 text-green-500">Logout</span>
                        <i class="fas fa-sign-out-alt text-green-500"></i>
                    </button>
                </div>
            </div>
        </nav>
    </div>
    <div class="md:hidden">
        <nav class="flex flex-col items-center space-y-4 py-4 hidden" id="mobileMenu">
            <a class="text-gray-700 transition-all duration-300 transform hover:text-green-500 hover:scale-105 hover:underline hover:underline-offset-4 hover:decoration-2" href="../index.php">Home</a>
            <a class="text-gray-700 transition-all duration-300 transform hover:text-green-500 hover:scale-105 hover:underline hover:underline-offset-4 hover:decoration-2" href="../program_donasi.php">Donasi</a>
            <a class="text-gray-700 transition-all duration-300 transform hover:text-green-500 hover:scale-105 hover:underline hover:underline-offset-4 hover:decoration-2" href="../about.php">About</a>
            <div class="relative">
                <button class="flex items-center bg-green-500 text-white px-3 py-1.5 rounded-full transition-all duration-300 transform hover:scale-110 hover:opacity-90" id="mobileProfileButton">
                    <img alt="User  profile picture" class="w-8 h-8 rounded-full mr-2" height="32" src="https://storage.googleapis.com/a1aa/image/atMAKXk6e6x3YiCISSVQGScPVe8P92tn7olRuYZl62etf0PPB.jpg" width="32"/>
                    <span><?php echo htmlspecialchars($user_name); ?></span>
                </button>
                <div class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg py-2 hidden" id="mobileProfileDropdown">
                    <img alt="User  profile picture" class="w-16 h-16 rounded-full mx-auto mb-2" height="64" src="https://storage.googleapis.com/a1aa/image/atMAKXk6e6x3YiCISSVQGScPVe8P92tn7olRuYZl62etf0PPB.jpg" width="64"/>
                    <p class="px-4 py-2 text-gray-700">Name: <?php echo htmlspecialchars($user_name); ?></p>
                    <p class="px-4 py-2 text-gray-700">Phone: <?php echo htmlspecialchars($user_phone); ?></p>
                    <p class="px-4 py-2 text-gray-700">Email: <?php echo htmlspecialchars($user_username); ?></p>
                    <button class="flex items-center px-4 py-2 text-gray-700 hover:bg-green-100 w-full" onclick="window.location.href='profile.php'">
                        <span class="mr-2 text-green-500">View My Profile</span>
                        <i class="fas fa-user text-green-500"></i>
                    </button>
                    <button class="flex items-center px-4 py-2 text-gray-700 hover:bg-green-100 w-full" onclick="window.location.href='../logout.php'">
                        <span class="mr-2 text-green-500">Logout</span>
                        <i class="fas fa-sign-out-alt text-green-500"></i>
                    </button>
                </div>
            </div>
        </nav>
    </div>
</header>

<script>
    document.getElementById('profileButton').addEventListener('click', function() {
        var dropdown = document.getElementById('profileDropdown');
        dropdown.classList.toggle('hidden');
    });

    document.getElementById('menuButton').addEventListener('click', function() {
        var mobileMenu = document.getElementById('mobileMenu');
        mobileMenu.classList.toggle('hidden');
    });

    document.getElementById('mobileProfileButton').addEventListener('click', function() {
        var mobileProfileDropdown = document.getElementById('mobileProfileDropdown');
        mobileProfileDropdown.classList.toggle('hidden');
    });
</script>
</body>
</html>
