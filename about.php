<?php
session_start();
include'includes/header.php';?>

<html lang="id">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0"/>
  <title>
   ALZA el ROHMAH: Peduli Anak Yatim dan Dhuafa
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
  <style>
   body {
            font-family: 'Roboto', sans-serif;
        }
        .popup {
            position: fixed;
            bottom: -100px;
            left: 50%;
            transform: translateX(-50%);
            transition: bottom 0.5s ease-in-out;
            z-index: 50;
        }
        .popup.show {
            bottom: 20px;
        }
        .photo-container {
            overflow: hidden;
            border-radius: 0.5rem;
            position: relative;
            height: 200px;
        }
        .photo-container img {
            transition: opacity 1s ease;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .photo-container img.hidden {
            opacity: 0;
        }
        .carousel {
            position: relative;
            width: 100%;
            height: 200px;
            overflow: hidden;
            border-radius: 0.5rem;
            max-width: 400px; /* Limit width on desktop */
            margin: 0 auto; /* Center the carousel */
        }
        .carousel img {
            position: absolute;
            top: 0;
            left: 100%;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: left 1s ease-in-out;
        }
        .carousel img.active {
            left: 0;
        }
        .carousel img.prev {
            left: -100%;
        }
  </style>
 </head>
 <body class="bg-gray-100 text-gray-800">
<!-- Header Section -->
    
<!-- About Section -->
    <section class="bg-green-500 py-12" id="about">
    <div class="container mx-auto text-center">
    <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
        <h2 class="text-3xl font-semibold mb-6">
        Tentang Yayasan ALZA el ROHMAH
        </h2>
    <div class="carousel mb-6">
        <img alt="Foto Yayasan Al-Zahra 1" class="rounded-lg shadow-lg active" height="200" src="./assets/images/fotoyayasan.png." width="400"/>
        <img alt="Foto Yayasan Al-Zahra 2" class="rounded-lg shadow-lg" height="200" src="./assets/images/dokumyayasan.png" width="400"/>
        <img alt="Foto Yayasan Al-Zahra 3" class="rounded-lg shadow-lg" height="200" src="./assets/images/dokum_7.jpg" width="400"/>
    </div>
        <p class="text-xl text-gray-700 mb-4 text-justify">
        Yayasan ALZA el ROHMAH berkomitmen untuk memberikan kehidupan yang lebih baik bagi anak-anak yatim dan dhuafa melalui pendidikan, kesehatan, dan pemberdayaan ekonomi.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h3 class="text-2xl font-bold mb-4">
        Sejarah Yayasan
        </h3>
        <p class="text-gray-600 text-justify">
        Yayasan Alza el Rohmah didirikan pada tahun 2011 oleh tiga tokoh inspiratif: H Ahmad Badrussalam, Drs Muhammad Yazid, dan Maman Suherman SE. Ide pendirian yayasan ini muncul saat H Ahmad Badrussalam menunaikan ibadah haji pada tahun 2009. Dalam perjalanannya, ia berdiskusi dengan pengasuh pondok pesantren Nihayatul Amal, H Tatang Sihabudin, serta H Gus Rifki dari pondok pesantren di Purwokerto. Dari diskusi tersebut lahirlah gagasan untuk mendirikan yayasan yang fokus pada pendidikan anak yatim dan kaum duafa.
        Pada awal berdirinya, yayasan ini hanya memiliki tujuh santri dengan satu ustaz sebagai pengajar. Namun, seiring waktu, jumlah santri meningkat pesat menjadi 31 dengan tiga ustaz. Saat ini, kami memiliki tiga bangunan utama sebagai fasilitas belajar dan merencanakan pembangunan gedung khusus untuk santri perempuan guna memperluas akses pendidikan.
        Yayasan Alza el Rohmah mengadopsi sistem pendidikan semi pesantren yang mengutamakan pembentukan karakter serta pengetahuan agama. Kami percaya bahwa setiap anak berhak mendapatkan pendidikan berkualitas tanpa memandang latar belakang ekonomi mereka.
        </p>
    </div>
  
 
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h3 class="text-2xl font-bold mb-4">
        Misi dan Visi
        </h3>
        <p class="text-gray-600 text-justify">

            Visi kami adalah untuk membentuk generasi yang tidak hanya cerdas secara akademis tetapi juga memiliki karakter yang kuat. Kami percaya bahwa pendidikan yang holistik akan mempersiapkan anak-anak untuk menjadi individu yang berdaya saing dan mampu memberikan kontribusi positif bagi masyarakat. Dengan mengintegrasikan pendidikan agama dan umum, kami berkomitmen untuk menanamkan nilai-nilai moral dan etika dalam setiap santri kami.
            
            <br>
            Misi: <br>

            Pendidikan Holistik: Menyediakan kurikulum yang seimbang antara pelajaran agama (60%) dan pelajaran umum (40%), sehingga santri tidak hanya memahami ilmu pengetahuan tetapi juga nilai-nilai spiritual.<br>
            Kepedulian Sosial: Mengutamakan kepedulian terhadap anak yatim dan kaum duafa tanpa mengandalkan bantuan dari pihak luar. Kami mengandalkan dukungan dari masyarakat yang peduli melalui donasi, baik dari individu maupun perusahaan.<br>
            Seleksi Ketat: Melaksanakan proses seleksi bagi kaum duafa agar bantuan yang diberikan tepat sasaran. Kami memiliki tim seleksi khusus untuk memastikan bahwa hanya mereka yang benar-benar membutuhkan yang diterima di yayasan.<br>
            Pengembangan Karakter: Mengajarkan nilai-nilai kemandirian, disiplin, dan kepedulian sosial kepada santri. Kami percaya bahwa setiap santri harus belajar untuk tidak meminta-minta, tetapi mampu berdiri di atas kaki sendiri dan menularkan kepedulian kepada orang lain.    
        </p>
    </div>
    </div>
    </section>
    <!-- Activities Section -->
  
        <div class="mt-12">
                <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
                    <h3 class="text-2xl font-bold mb-4">Dokumentasi Kegiatan</h3>
                    <p class="text-gray-600 mb-4">Berikut adalah beberapa kegiatan yang dilakukan oleh Yayasan Al-Zahra untuk mendukung anak-anak yatim dan dhuafa:</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="photo-container">
                            <img src="./assets/images/dokum_1.jpg" alt="Foto kegiatan" class="w-full h-full object-cover">
                            </div>
                        <div class="photo-container">
                            <img src="./assets/images/dokum_4.jpg" alt="Foto kegiatan" class="w-full h-full object-cover">
                          </div>
                        <div class="photo-container">
                            <img src="./assets/images/dokum_7.jpg" alt="Foto kegiatan" class="w-full h-full object-cover">
                          </div>
                        <div class="photo-container">
                            <img src="./assets/images/dokum_11.jpg" alt="Foto kegiatan" class="w-full h-full object-cover">
                          </div>
                        <div class="photo-container">
                            <img src="./assets/images/dokum_15.jpg" alt="Foto kegiatan" class="w-full h-full object-cover">
                          </div>
                        <div class="photo-container">
                            <img src="./assets/images/dokum_12.jpg" alt="Foto kegiatan" class="w-full h-full object-cover">
                          </div>
                    </div>
                </div>
            </div>
    

    <!-- Donation Instructions Section -->
    <div class="mt-12" id="donation-instructions">
     <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
     <h3 class="text-2xl font-bold mb-4">
       Cara Anda Bisa Membantu
      </h3>
      <p class="text-gray-600">
       Anda dapat mendukung anak-anak yatim dan dhuafa dengan cara berdonasi atau menjadi relawan kami. Setiap kontribusi Anda sangat berarti!
      </p>
      <h3 class="text-2xl font-bold mb-4">
       Tata Cara Donasi
      </h3>
      <ol class="list-decimal list-inside text-left text-gray-600 mb-4">
       <li>
        Pilih jumlah donasi yang ingin Anda berikan.
       </li>
       <li>
        Isi formulir donasi dengan informasi yang diperlukan.
       </li>
       <li>
        Pilih metode pembayaran yang Anda inginkan.
       </li>
       <li>
        Konfirmasi pembayaran Anda.
       </li>
       <li>
        Anda akan menerima email konfirmasi setelah donasi berhasil.
       </li>
      </ol>
      <a class="bg-green-500 text-white px-6 py-3 rounded-full hover:bg-green-600 transition duration-300" href="program_donasi.php" id="donateButton">
       Donasi Sekarang
      </a>
     
     </div>
      </div>
    </div>
   </div>
  </section>
  <!-- Popup Donation Button -->
  <div class="popup bg-green-500 text-white px-6 py-3 rounded-full shadow-lg" id="popup">
   <a class="hover:bg-green-600 transition duration-300" href="donate.php">
    Donasi Sekarang
   </a>
  </div>
  <script>
 
        function cycleImages() {
            const carousel = document.querySelector('.carousel');
            const images = carousel.querySelectorAll('img');
            let currentIndex = 0;

            setInterval(() => {
                images[currentIndex].classList.remove('active');
                images[currentIndex].classList.add('prev');
                currentIndex = (currentIndex + 1) % images.length;
                images[currentIndex].classList.add('active');
                images[currentIndex].classList.remove('prev');
            }, 3000);
        }

        window.onload = cycleImages;
  </script>

    <!-- Footer -->
    <?php include'includes/footer.php';?>
 </body>
</html>