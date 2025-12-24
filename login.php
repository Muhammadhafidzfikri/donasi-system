<?php
    session_start(); // Memulai session untuk mengakses variabel session
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
    <script>
        // Fungsi untuk menutup pop-up
        function closePopup() {
            document.getElementById("popup").style.display = "none";
        }
    </script>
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
            display: none; /* Sembunyikan pop-up secara default */
            position: fixed;
            top: 50%; /* Posisi vertikal */
            left: 50%; /* Posisi horizontal */
            transform: translate(-50%, -50%) translateY(-100%); /* Mulai dari atas */
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            padding: 20px;
            width: 300px;
            text-align: center;
            opacity: 0; /* Mulai dengan transparan */
            transition: transform 0.5s ease, opacity 0.5s ease; /* Transisi smooth */
        }

        .popup.show {
            display: block; /* Tampilkan pop-up */
            transform: translate(-50%, -50%); /* Pindahkan ke posisi tengah */
            opacity: 1; /* Tampilkan pop-up */
        }

        /* Animasi dan gaya untuk checkmark */
        @keyframes checkmark {
            0% {
                stroke-dashoffset: 50;
            }
            100% {
                stroke-dashoffset: 0;
            }
        }

        .checkmark {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #fff;
            stroke-miterlimit: 10;
            margin: 10% auto;
            box-shadow: inset 0px 0px 0px #7ac142;
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
        }

        .checkmark__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #7ac142;
            fill: none;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .checkmark__check {
            transform-origin: 50% 50%;
            stroke-dasharray: 50;
            stroke-dashoffset: 50;
            animation: checkmark 0.6s cubic-bezier(0.65, 0, 0.45, 1) 0.7s forwards;
        }

        @keyframes stroke {
            100% {
                stroke-dashoffset: 0;
            }
        }

        @keyframes scale {
            0%, 100% {
                transform: none;
            }
            50% {
                transform: scale3d(1.1, 1.1, 1);
            }
        }

        @keyframes fill {
            100% {
                box-shadow: inset 0px 0px 0px 30px #7ac142;
            }
        }

        /* Animasi dan gaya untuk cross */
        @keyframes cross {
            0% {
                stroke-dashoffset: 50;
            }
            100% {
                stroke-dashoffset: 0;
            }
        }

        .cross {
            width: 56px;
            height : 56px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #fff;
            stroke-miterlimit: 10;
            margin: 10% auto;
            box-shadow: inset 0px 0px 0px #e74c3c;
            animation: fillCross .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
        }

        .cross__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #e74c3c;
            fill: none;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .cross__line1, .cross__line2 {
            transform-origin: 50% 50%;
            stroke-dasharray: 50;
            stroke-dashoffset: 50;
            animation: cross 0.6s cubic-bezier(0.65, 0, 0.45, 1) 0.7s forwards;
        }

        @keyframes fillCross {
            100% {
                box-shadow: inset 0px 0px 0px 30px #e74c3c;
            }
        }
    </style>
</head>
<!-- Navbar -->
 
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
   

    <!-- Konten Halaman -->
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-4xl flex flex-col md:flex-row mx-auto mt-10">
        <div class="w-full md:w-1/2 flex justify-center mb-6 md:mb-0">
            <img alt="A placeholder image" class="rounded-lg" height="400" src="./assets/images/logo.jpg" width="400"/>
        </div>
        <div class="w-full md:w-1/2 flex flex-col justify-center">
            <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
            <form method="post" action="includes/login_process.php">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="username">Email</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="username" name="username" type="text" placeholder="Username" required />
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">Password</label>
                 <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline" id="password" name="password" type="password" placeholder="Password" required />
                </div>
                <div class="flex items-center justify-between mb-4">
                    <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">Login</button>
                </div>
            </form>
            <p class="text-center text-gray-600 text-sm">
                Belum punya akun?
                <a class="text-blue-500 hover:text-blue-800" href="register.php">Daftar</a>
            </p>
        </div>
    </div>

 <!-- Pop-up untuk menampilkan pesan sukses -->
 <div id="popupSuccess" class="popup">
        <div class="p-6 flex items-center justify-center">
            <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
            </svg>
        </div>
        <div class="p-6">
            <h2 class="text-xl font-bold text-gray-800">Login Berhasil!</h2>
            <p class="mt-2 text-gray-600">Tunggu sejenak!</p>
        </div>
        <button onclick="closePopup('popupSuccess')">Close</button>
    </div>

<!-- Pop-up untuk menampilkan pesan gagal -->
<div id="popupFailure" class="popup">
    <div class="p-6 flex items-center justify-center">
        <svg class="cross" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
            <circle class="cross__circle" cx="26" cy="26" r="25" fill="none"/>
            <path class="cross__line1" fill="none" d="M16 16 36 36"/>
            <path class="cross__line2" fill="none" d="M36 16 16 36"/>
        </svg>
    </div>
    <div class="p-6">
        <h2 class="text-xl font-bold text-gray-800">Login Gagal!</h2>
        <p class="mt-2 text-gray-600">Username atau password salah.</p>
    </div>
    <button onclick="closePopup('popupFailure')">Close</button>
</div>
</div>
    
    <script>
        function showPopup(type) {
            const popup = document.getElementById(type);
            popup.classList.add('show'); // Tambahkan kelas show untuk memicu animasi
        }

        function closePopup(type) {
            const popup = document.getElementById(type);
            popup.classList.remove('show'); // Hapus kelas show untuk menyembunyikan pop-up
        }

        // Cek apakah ada pesan sukses atau gagal dalam session
        <?php if (isset($_SESSION['login_success'])): ?>
            showPopup('popupSuccess');
            <?php unset($_SESSION['login_success']); ?>
        <?php elseif (isset($_SESSION['login_error'])): ?>
            showPopup('popupFailure');
         <?php unset($_SESSION['login_error']); ?>
        <?php endif; ?>
    </script>
</body>
</html>
