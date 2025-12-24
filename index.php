<?php
    session_start(); // Memulai session untuk mengakses variabel session
    ?>
<html>
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="ALZA el ROHMAH - Yayasan Anak Yatim dan Dhuafa. Membantu menciptakan masa depan yang lebih baik bagi anak-anak yang membutuhkan.">
  <meta name="keywords" content="donasi, yayasan anak yatim, dhuafa, bantuan sosial, peduli sesama, ALZA el ROHMAH, anak yatim piatu">
  <meta name="author" content="ALZA el ROHMAH">

    <title>ALZA el ROHMAH: Peduli Anak Yatim dan Dhuafa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&amp;display=swap" rel="stylesheet"/>

<style>
  
        .brand-logo {
        filter: grayscale(100%);
        transition: filter 0.3s, transform 0.3s;
      }
      .brand-logo:hover {
        filter: grayscale(0%);
        transform: scale(1.1);
      }
        @keyframes typing {
        from {
        width: 0;
        }
        to {
        width: 100%;
        }
      }
        @keyframes blink-caret {
          from, to {
          border-color: transparent;
          }
          50% {
          border-color: #fff;
          }
        }

        .carousel {
            position: relative;
            overflow: hidden;
                    
        }
        .carousel-inner {
            display: flex; /* Removed the extra 's' */
            transition: transform 0.5s ease-in-out; /* This line is fine */
        }

        .carousel-item {
            min-width: 100%; /* Added missing semicolon */
            box-sizing: border-box; /* This line is fine */
            position: relative; /* This line is fine */
        }
        .carousel-control {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
        }
        .carousel-control.prev {
            left: 10px;
        }
        .carousel-control.next {
            right: 10px;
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
        .hero-content {
            background: rgba(0, 0, 0, 0.5);
            padding: 2rem;
            border-radius: 0.5rem;
        }
        .arabic {
            font-size: 1.5rem;
            font-weight: bold;
            color: #4A5568;
        }
      
  </style>
 </head>

<body class="font-roboto bg-gray-100">
  

  <?php
    include'includes/header.php';?>
<!---carousel--->
  <class="container mx-auto mt-6">
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
      <div class="carousel">
        <div class="carousel-inner">
          <div class="carousel-item">
            <img alt="Banner image 1 with people and text" class="w-full" src="./assets/images/1200x400(1).png"/>
          </div>
          <div class="carousel-item">
            <img alt="Banner image 2 with people and text" class="w-full" src="./assets/images/1200x400(2).png"/>
          </div>
          <div class="carousel-item">
            <img alt="Banner image 3 with people and text" class="w-full" src="./assets/images/1200x400(3).png"/>
          </div>
        </div>
          <button class="carousel-control prev" onclick="prevSlide()">
          ❮
          </button>
          <button class="carousel-control next" onclick="nextSlide()">
          ❯
          </button>
      </div>
    </div>
<br>

  <!-- Text Section -->
<div class="flex flex-col lg:flex-row w-full">
  <div class="flex flex-col w-full lg:w-1/2 justify-center items-start p-8">
    <h1 class="text-3xl md:text-5xl text-green-500 tracking-loose">
      Yayasan Anak Yatim Dan Dhuafa 
      "ALZA el ROHMAH"
    </h1>
    <h2 class="text-3xl md:text-5xl leading-relaxed md:leading-snug mb-4">
      Bersama Kita Bisa
    </h2>
    <p class="text-sm md:text-base text-gray-500 mb-4">
      Mari bergabung bersama kami untuk membantu mereka yang membutuhkan. Setiap donasi Anda sangat berarti bagi mereka.
    </p>
    <a class="bg-green-500 text-white px-6 py-3 rounded shadow-lg uppercase tracking-wider hover:bg-green-400 transition-colors" href="program_donasi.php">
      Donasi Sekarang
    </a>
  </div>

<!-- Image Section -->
<div class="p-8 mt-12 lg:mt-0 lg:w-1/2">
    <div class="relative w-full h-64 md:h-96">
      <img alt="Image" class="rounded-lg shadow-lg w-full h-full object-cover" src="./assets/images/dokumyayasan.png" />
     </div>
  </div>
</div>

<!-- mengapa saling bantu -->
    <section class="mt-8 text-center">
    <div class="bg-white p-6 rounded-lg shadow-lg">
    <div class="py-12">
    <div class="container mx-auto text-center">
      <h2 class="text-2xl font-bold mb-6">
      Jadilah Bagian dari 
        <span class="text-green-500">Perubahan yang Lebih Baik!</span>
      </h2>
    <div class="flex justify-center space-x-12">
      <div class="text-center">
      <i class="fas fa-heart text-green-500 text-4xl mb-2">
      </i>
      <h3 class="font-bold">
       Bantu
      </h3>
      <p>
       Bantu Mereka yang Membutuhkan
      </p>
     </div>
     <div class="text-center">
      <i class="fas fa-hand-holding-usd text-green-500 text-4xl mb-2">
      </i>
      <h3 class="font-bold">
       Praktis
      </h3>
      <p>
      Donasi sesuai kemampuanmu 
      </p>
     </div>
     <div class="text-center">
      <i class="fas fa-bullseye text-green-500 text-4xl mb-2">
      </i>
      <h3 class="font-bold">
       Tepat Sasaran
      </h3>
      <p>
      Tepat pada Penerima yang Tepat
      </p>
     </div>
    </div>
   </div>
    </section>

    <!-- Hadist Section -->
    <section id="hadist" class="py-12">
        <div class="container mx-auto px-4">
        
            <h5 class="text-3xl md:text-4xl font-bold text-center mb-8"> Berbagi Kasih untuk Anak Yatim dan Dhuafa <br>
            "Sedekah Anda, Berkah untuk Masa Depan Mereka"</h5>
            <p class="text-justify mt-8 text-lg">Anak yatim dan dhuafa adalah golongan yang sangat membutuhkan perhatian dan kasih sayang. Dengan berdonasi melalui platform ini, Anda berperan serta dalam menciptakan masa depan yang lebih baik bagi mereka. Mari berbagi kebahagiaan dengan mereka yang membutuhkan, dan dapatkan pahala berlimpah di sisi Allah. Berikut hadist-hadistnya:</p>
        
            <div class="bg-white p-6 rounded-lg shadow-lg mb-6 fade-in">
                <p class="arabic mb-4">"أَنَا وَكَافِلُ الْيَتِيمِ فِي الْجَنَّةِ هَاتَيْنِ"</p>
                <p><strong>Arti:</strong> "Aku dan orang yang mengurus anak yatim di surga seperti ini," lalu beliau (Rasulullah SAW) menunjuk dua jarinya, jari telunjuk dan jari tengah. (HR. Bukhari)</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-lg mb-6 fade-in">
                <p class="arabic mb-4">"خَيْرُ بَيْتٍ فِيهِ يَتِيمٌ يُحْسَنُ إِلَيْهِ"</p>
                <p><strong>Arti:</strong> "Sebaik-baik rumah adalah rumah yang di dalamnya terdapat anak yatim yang diperlakukan dengan baik." (HR. Ibn Majah)</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-lg mb-6 fade-in">
                <p class="arabic mb-4">"مَا مِنْ يَوْمٍ يُصْبِحُ فِيهِ عِبَادُ اللَّـهِ إِلَّا وَيُصِيبُ فِيهِ بَعْضُهُمْ فَضْلًا فِي الرَّحْمَةِ"</p>
                <p><strong>Arti:</strong> "Setiap hari, Allah menurunkan rahmat-Nya kepada umat-Nya, dan tidak ada seorang pun yang memberi sedekah, kecuali Allah akan menggantinya dengan yang lebih baik." (HR. Bukhari dan Muslim)</p>
            </div>
            </div>
    </section>
  
  <!-- card -->
          <div class="bg-green-500 text-white p-6 mt-6">
          <div class="max-w-7xl mx-auto">
          <div class="flex flex-col md:flex-row items-center space-x-4">
            <!-- Placeholder for Image on the left -->
            <div class="md:w-1/2 flex justify-center md:justify-start">
            <div class="w-full h-80 bg-gray-300 rounded-lg shadow-lg flex items-center justify-center">
              <img alt="image" class="rounded-lg shadow-lg w-full h-full object-cover" src="./assets/images/kata_kata.png"/>
            </div>
            </div>
            <!-- Text on the right -->
            <div class="md:w-1/2 text-center md:text-left mt-4 md:mt-0">
            <h1 class="text-4xl font-bold">
              Yuk bantu mereka yang membutuhkan!
            </h1>
            <a class="bg-white text-green-500 font-bold py-2 px-4 rounded-full mt-4 inline-block" href="program_donasi.php">
              Donasi Sekarang
            </a>
            </div>
          </div>
          </div>
          </div>



            <!-- Kegiatan pada Yayasan -->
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


            <?php

include 'config/db.php';

// Ambil program donasi yang masih aktif dan visible (ditampilkan)
$sql = "SELECT * FROM program_donasi WHERE status = 'aktif' AND tanggal_selesai >= CURDATE() AND is_visible = 1";
$result = $conn->query($sql);
?>
    <!-- Campaign Section -->
  <div class="max-w-7xl mx-auto mt-8 relative group">
    <div class="relative z-10">
      <h2 class="text-2xl font-bold mb-4 text-center">Program Donasi Yatim dan Dhuafa!</h2>
    </div>

        
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        
        // Loop card program donasi
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $foto_program = !empty($row['foto']) ? 'uploads/' . htmlspecialchars($row['foto']) : 'default.jpg';
                
                // Hitung persentase progress
                $progress = ($row['total_terkumpul'] / $row['nominal_goals']) * 100;
                $progress = $progress > 100 ? 100 : $progress; // Batasi progress maksimal 100%

                echo "
                <div class='bg-white rounded-lg shadow-lg overflow-hidden w-64 mx-auto'>
                    <img src='" . $foto_program . "' alt='" . htmlspecialchars($row['nama_program']) . "' class='w-full h-32 object-cover'>
                    <div class='p-3'>
                        <h3 class='text-sm font-bold truncate'>" . htmlspecialchars($row['nama_program']) . "</h3>
                        <p class='text-xs text-gray-600 mt-1 truncate'>" . htmlspecialchars($row['keterangan']) . "</p>
                        
                        <!-- Informasi Batas Akhir -->
                        <p class='text-xs text-gray-500 mt-2'>Batas Akhir: " . date('d-m-Y', strtotime($row['tanggal_selesai'])) . "</p>
                        
                        <!-- Progress Bar -->
                        <div class='mt-2'>
                            <div class='flex items-center'>
                                <span class='text-yellow-500 font-bold text-sm'>Rp " . number_format($row['total_terkumpul'], 0, ',', '.') . "</span>
                                <span class='text-gray-500 text-xs ml-2'>dari Rp " . number_format($row['nominal_goals'], 0, ',', '.') . "</span>
                            </div>
                            <div class='w-full bg-gray-200 rounded-full h-2 mt-2'>
                                <div class='bg-yellow-500 h-2 rounded-full' style='width: " . $progress . "%'></div>
                            </div>
                            <p class='text-xs text-gray-600 mt-1'>" . round($progress, 2) . "% Tercapai</p>
                        </div>
                        
                        <!-- Tombol Donasi -->
                        <a href='program_donasi.php' class='bg-green-600 text-white text-xs font-bold py-2 px-4 rounded-full mt-3 inline-block text-center w-full'>DONASI</a>
                    </div>
                </div>
                ";
            }
        } else {
            echo "<p class='text-center text-sm font-semibold text-gray-600'>Tidak ada program donasi aktif yang dapat ditampilkan.</p>";
        }
        ?>
    </div>
</div>
</div>

<br> 
   

  <!-- Statistics -->
  <section class="bg-green-500 text-white py-12">
   <div class="container mx-auto flex justify-center space-x-12">
    <div class="text-center">
     <i class="fas fa-users text-4xl mb-2">
     </i>
     <h3 class="text-2xl font-bold">
      0
     </h3>
     <p>
      Rekan-Rekan yang sudah membantu
     </p>
    </div>
    <div class="text-center">
     <i class="fas fa-dollar-sign text-4xl mb-2">
     </i>
     <h3 class="text-2xl font-bold">
      Rp. 0
     </h3>
     <p>
      Donasi terkumpul
     </p>
    </div>
   </div>
  </section>
  <main>
  <!-- Brand Peduli -->
  <section class="py-12">
   <div class="container mx-auto text-center">
    <h2 class="text-2xl font-bold mb-6">
     #PeduliBersama
    </h2>
    <div class="flex justify-center space-x-12">
     <img alt="Brand 1 logo" class="brand-logo" height="50" src="https://storage.googleapis.com/a1aa/image/Jdxktd9afQxkViZspXHotkYtLLQkutNVEuO2l5s7IOjAqQ3JA.jpg" width="100"/>
     <img alt="Brand 2 logo" class="brand-logo" height="50" src="https://storage.googleapis.com/a1aa/image/2wISij10hyI0F9FIhKgD6upqja3eHWL551LdATBfZ9f4nCdnA.jpg" width="100"/>
     <img alt="Brand 3 logo" class="brand-logo" height="50" src="https://storage.googleapis.com/a1aa/image/D4qJYzWnN9YIHpqgpuHdCopNTeT8vRdSOPTKr7B4KFNBqQ3JA.jpg" width="100"/>
     <img alt="Brand 4 logo" class="brand-logo" height="50" src="https://storage.googleapis.com/a1aa/image/dNdaavYmeiwBOKW85DUjHJkcSRhfkNRAXznn5afefkp0fUo7E.jpg" width="100"/>
     <img alt="Brand 5 logo" class="brand-logo" height="50" src="https://storage.googleapis.com/a1aa/image/aYet5W4b8X3es0dffUeNFASk171AOfLONJjKAYyWucj3fpQ3JA.jpg" width="100"/>
    </div>
   </div>
  </section>
  </main>
    <!-- Footer -->
    <?php include'includes/footer.php';?>


  <script>
   let currentSlide = 0;

        function showSlide(index) {
            const slides = document.querySelectorAll('.carousel-item');
            if (index >= slides.length) {
                currentSlide = 0;
            } else if (index < 0) {
                currentSlide = slides.length - 1;
            } else {
                currentSlide = index;
            }
            const offset = -currentSlide * 100;
            document.querySelector('.carousel-inner').style.transform = `translateX(${offset}%)`;
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        // Auto slide every 5 seconds
        setInterval(nextSlide, 5000);

        


  </script>
 </body>
</html>
