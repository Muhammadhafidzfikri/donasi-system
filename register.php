<?php
session_start();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
    <style>
        html, body {
            height: 100%; /* Memastikan html dan body mengisi seluruh tinggi layar */
            margin: 0; /* Menghapus margin default */
            padding: 0; /* Menghapus padding default */
}
        body {
            font-family: 'Roboto', sans-serif;
            background-image: url("./assets/images/background.png");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    .popup {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    padding: 15px 25px;
    border-radius: 5px;
    font-size: 16px;
    font-weight: bold;
    color: #fff;
    z-index: 1000;
    opacity: 0; /* Awalnya tersembunyi */
    visibility: hidden; /* Agar tidak bisa diakses */
    transition: opacity 0.5s ease, visibility 0.5s ease;
}

/* Tipe pesan sukses */
.popup.success {
    background-color: #4CAF50;
}

/* Tipe pesan error */
.popup.error {
    background-color: #F44336;
}

/* Tampilkan pop-up */
.popup.show {
    opacity: 1;
    visibility: visible;
}

    </style>
</head>

<body class="bg-gray-100 flex flex-col">
    <header class="bg-white shadow-md transition-all duration-300">
        <div class="container mx-auto flex justify-between items-center py-4 px-6">
        <img alt="yayasanalzaelrohmah" class="h-10" src="./assets/images/logohead.png" />
            <nav class="flex items-center space-x-4">
                <a class="text-gray-700 transition-all duration-300 transform hover:text-green-500 hover:scale-105 hover:underline hover:underline-offset-4 hover:decoration-2" href="index.php">
                Home
                </a>
                <a class="text-gray-700 transition-all duration-300 transform hover:text-green-500 hover:scale-105 hover:underline hover:underline-offset-4 hover:decoration-2" href="program_donasi.php">
                Donasi
                </a>
                <a class="text-gray-700 transition-all duration-300 transform hover:text-green-500 hover:scale-105 hover:underline hover:underline-offset-4 hover:decoration-2" href="about.php">
                About
                </a>
                <a class="bg-green-500 text-white px-4 py-2 rounded transition-all duration-300 transform hover:scale-110 hover:opacity-90" href="login.php">
                Login
                </a>
            </nav>  
        </div>
        </header>
<div class=" flex items-center justify-center h-screen">
<div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-4xl flex flex-col md:flex-row">
        <div class="w-full md:w-1/2 flex justify-center mb-6 md:mb-0">
            <img alt="Placeholder image" class="rounded-lg" height="400" src="./assets/images/logo.jpg" width="400"/>
        </div>
        <div class="w-full md:w-1/2 flex flex-col justify-center">
            <h2 class="text-2xl font-bold mb-6 text-center">Sign Up</h2>
            <form method="post" action="includes/register_process.php">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Nama Lengkap</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="name" name="name" type="text" placeholder="Nama Lengkap" required />
                </div>

                <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">Nomor Telepon</label>
                <input
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    id="phone"
                    name="phone"
                    type="tel"
                    placeholder="081234567890"
                    required
                    pattern="[0-9+]{10,15}"
                    oninput="this.value=this.value.slice(0,15)"
                />
            </div>

                

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="username">Email</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="username" name="username" type="email" placeholder="Masukkan email Anda" required />
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">Password</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline" id="password" name="password" type="password" placeholder="Password" required />
                </div>
                
                <div class="flex items-center justify-between mb-4">
                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">Sign Up</button>
                </div>
            </form>
            <p class="text-center text-gray-600 text-sm">
                Sudah punya akun?
                <a class="text-blue-500 hover:text-blue-800" href="login.php">Login</a>
            </p>
        </div>
    </div>
</div>
    
<?php if (isset($_SESSION['error']) || isset($_SESSION['message'])): ?>
        <div id="popup-message" class="popup <?php echo isset($_SESSION['error']) ? 'error' : 'success'; ?>">
            <?php 
            echo isset($_SESSION['error']) ? $_SESSION['error'] : $_SESSION['message'];
            unset($_SESSION['error'], $_SESSION['message']);
            ?>
        </div>
    <?php endif; ?>

    <script>
    window.onload = function() {
        const popup = document.getElementById('popup-message');
        if (popup) {
            popup.classList.add('show');
            setTimeout(() => {
                popup.classList.remove('show');
            }, 3000);
        }
    };
    </script>
</body>
</html>
