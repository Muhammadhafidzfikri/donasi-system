<?php include 'includes/header.php'; ?>
<html>
<head>
  <title>AyoBantu</title>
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
    .typing-text {
      display: inline-block;
      overflow: hidden;
      white-space: nowrap;
      border-right: 0.15em solid #fff;
      animation: typing 3.5s steps(30, end) infinite, blink-caret 0.75s step-end infinite;
    }
    .carousel {
      position: relative;
      overflow: hidden;
    }
    .carousel-inner {
      display: flex;
      transition: transform 0.5s ease-in-out;
    }
    .carousel-item {
      min-width: 100%;
      box-sizing: border-box;
      position: relative;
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
    .typing-text {
      position: absolute;
      bottom: 20px;
      left: 20px;
      color: white;
      font-size: 24px;
      font-weight: bold;
      background-color: rgba(0, 0, 0, 0.5);
      padding: 10px;
      border-radius: 5px;
    }
    .loading {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(255, 255, 255, 0.8);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    opacity: 1;
    transition: opacity 10.0s ease;
}

.loading.fade-out {
    opacity: 0;
    pointer-events: none; /* Disable interaction */
}
  </style>
</head>
<body class="font-roboto bg-gray-100">
  <header class="bg-white shadow-md">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
      <img alt="AyoBantu logo" class="h-10" src="https://placehold.co/150x50" />
      <nav class="flex items-center space-x-4">
        <a class="text-gray-700" href="#">Home</a>
        <a class="text-gray-700" href="#">blog</a>
        <a class="bg-yellow-400 text-white px-4 py-2 rounded transition-all duration-300 transform hover:scale-110 hover:opacity-90" href="#">
          Login
        </a>
      </nav>
    </div>
  </header>
  
  <div id="loading" class="loading">
    <img src="https://placehold.co/150x50" alt="Loading..." />
</div>
  <div class="container mx-auto mt-6">
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
      <div class="carousel">
        <div class="carousel-inner">
          <div class="carousel-item">
            <img alt="Banner image 1 with people and text" class="w-full" src="https://placehold.co/1200x400"/>
            <div class="typing-text" id="typing-text">
            </div>
          </div>
          <div class="carousel-item">
            <img alt="Banner image 2 with people and text" class="w-full" src="https://placehold.co/1200x400"/>
          </div>
          <div class="carousel-item">
            <img alt="Banner image 3 with people and text" class="w-full" src="https://placehold.co/1200x400"/>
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

    <section class="mt-8 text-center">
      <h2 class="text-xl font-bold text-gray-800">
        Bantu mereka yang membutuhkan
      </h2>
      <div class="flex flex-wrap justify-center space-x-4 mt-4">
        <div class="flex flex-col items-center group">
          <img alt="Icon 1" class="h-16 w-16 rounded-full transition-transform duration-300 transform group-hover:scale-110" src="https://placehold.co/50x50"/>
          <span class="text-gray-600 mt-2">
            Kesehatan
          </span>
        </div>
        <div class="flex flex-col items-center group">
          <img alt="Icon 2" class="h-16 w-16 rounded-full transition-transform duration-300 transform group-hover:scale-110" src="https://placehold.co/50x50"/>
          <span class="text-gray-600 mt-2">
            Pendidikan
          </span>
        </div>
        <div class="flex flex-col items-center group">
          <img alt="Icon 3" class="h-16 w-16 rounded-full transition-transform duration-300 transform group-hover:scale-110" src="https://placehold.co/50x50"/>
          <span class="text-gray-600 mt-2">
            Kemanusiaan
          </span>
        </div>
        <div class="flex flex-col items-center group">
          <img alt="Icon 4" class="h-16 w-16 rounded-full transition-transform duration-300 transform group-hover:scale-110" src="https://placehold.co/50x50"/>
          <span class="text-gray-600 mt-2">
            Lingkungan
          </span>
        </div>
        <div class="flex flex-col items-center group">
          <img alt="Icon 5" class="h-16 w-16 rounded-full transition-transform duration-300 transform group-hover:scale-110" src="https://placehold.co/50x50"/>
          <span class="text-gray-600 mt-2">
            Sosial
          </span>
        </div>
      </div>
    </section>
  </div>

  <div class="bg-red-600 text-white p-6 mt-6">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-col md:flex-row items-center">
        <div class="md:w-1/2">
          <img alt="People helping each other" class="rounded-lg shadow-lg" height="200" src="https://storage.googleapis.com/a1aa/image/HluM5a6GHIoWEVlAibtgLf4AINF72T0mG67SqIuwwgvzxQ3 JA.jpg" width="300"/>
        </div>
        <div class="md:w-1/2 text-center md:text-left mt-4 md:mt-0">
          <h1 class="text-4xl font-bold">
            Ayo Berbagi di #BantuMakan
          </h1>
          <p class="mt-2">Sebuah gerakan kemanusiaan untuk berbagi makanan kepada saudara kita yang kelaparan</p>
          <p class="mt-2">Sekecil apapun bantuanmu, akan berdampak bagi mereka!</p>
          <a class="bg-white text-red-600 font-bold py-2 px-4 rounded-full mt-4 inline-block" href="#">DONASI DI</a>
          <p class="mt-2">ayobantu.com/bantumakan</p>
        </div>
      </div>
    </div>
  </div>
<!-- Campaign Section -->
<div class="max-w-7xl mx-auto mt-8">
  <h2 class="text-2xl font-bold mb-4">Campaign Donasi Yatim Piatu dan Dhuafa Minggu Ini!</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <!-- Campaign Card 1 -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
      <img alt="Campaign image 1" class="w-full h-48 object-cover" height="200" src="https://storage.googleapis.com/a1aa/image/SQstlmqDgdbNBJOcj3xPwNNf7SMh9xKHFitlv0dSPr62xQ3JA.jpg" width="300"/>
      <div class="p-4">
        <h3 class="text-lg font-bold">Bantu Anak Yatim Piatu di Panti Asuhan</h3>
        <p class="text-gray-600 mt-2">Mari bantu anak-anak yatim piatu yang membutuhkan tempat tinggal dan pendidikan.</p>
        <div class="mt-4">
          <div class="flex items-center">
            <span class="text-yellow-500 font-bold">Rp 2.000.000</span>
            <span class="text-gray-500 ml-2">terkumpul dari Rp 5.000.000</span>
          </div>
          <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
            <div class="bg-yellow-500 h-2 rounded-full" style="width: 40%"></div>
          </div>
        </div>
        <button class="bg-green-600 text-white font-bold py-2 px-4 rounded-full mt-4 w-full">DONASI</button>
      </div>
    </div>

    <!-- Campaign Card 2 -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
      <img alt="Campaign image 2" class="w-full h-48 object-cover" height="200" src="https://storage.googleapis.com/a1aa/image/jzlast7gwFqJPZfoB7MRPJ0JbYazyOWmWHTeqMAqZIqsjhuTA.jpg" width="300"/>
      <div class="p-4">
        <h3 class="text-lg font-bold">Bantu Dhuafa di Pedesaan</h3>
        <p class="text-gray-600 mt-2">Donasi untuk membantu dhuafa di pedesaan mendapatkan akses kesehatan dan pangan.</p>
        <div class="mt-4">
          <div class="flex items-center">
            <span class="text-yellow-500 font-bold">Rp 1.500.000</span>
            <span class="text-gray-500 ml-2">terkumpul dari Rp 4.000.000</span>
          </div>
          <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
            <div class="bg-yellow-500 h-2 rounded-full" style="width: 37.5%"></div>
          </div>
        </div>
        <button class="bg-green-600 text-white font-bold py-2 px-4 rounded-full mt-4 w-full">DONASI</button>
      </div>
    </div>

    <!-- Campaign Card 3 -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
      <img alt="Campaign image 3" class="w-full h-48 object-cover" height="200" src="https://storage.googleapis.com/a1aa/image/lNLWZ7STc37IHlyPTR74P89aTbu6QD1DCkJs_YIZBIaY6Yo7E.jpg" width="300"/>
      <div class="p-4">
        <h3 class="text-lg font-bold">Bantu Pendidikan Anak Yatim</h3>
        <p class="text-gray-600 mt-2">Dukung pendidikan anak-anak yatim untuk masa depan yang lebih baik.</p>
        <div class="mt-4">
          <div class="flex items-center">
            <span class="text-yellow-500 font-bold">Rp 3.000.000</span>
            <span class="text-gray-500 ml-2">terkumpul dari Rp 6.000.000</span>
          </div>
          <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
            <div class="bg-yellow-500 h-2 rounded-full" style="width: 50%"></div>
          </div>
        </div>
        <button class="bg-green-600 text-white font-bold py-2 px-4 rounded-full mt-4 w-full">DONASI</button>
      </div>
    </div>
  </div>
</div>

  <footer class="bg-gray-800 text-white py-4 mt-8">
    <div class="container mx-auto text-center">
      <p>&copy; 2024 AyoBantu. Semua hak cipta dilindungi.</p>
    </div>
  </footer>

  <script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-item');
    const typingText = document.getElementById('typing-text');

    function showSlide(index) {
      const totalSlides = slides.length;
      currentSlide = (index + totalSlides) % totalSlides;
      document.querySelector('.carousel-inner').style.transform = `translateX(-${currentSlide * 100}%)`;
      if (currentSlide === 0) {
        typingText.textContent = "Ayo Berbagi dan Menjadi Pahlawan";
      } else {
        typingText.textContent = "";
      }
    }

    function nextSlide() {
      showSlide(currentSlide + 1);
    }

    function prevSlide() {
      showSlide(currentSlide - 1);
    }

    setInterval(nextSlide, 5000); // Auto next slide every 5 seconds

    window.onload = function() {
    const loading = document.getElementById('loading');
    loading.classList.add('fade-out');

    // Menghapus elemen loading setelah animasi selesai
    setTimeout(() => {
        loading.style.display = 'none';
    }, 1000); // Sesuaikan dengan durasi animasi
};
  </script>
</body>
</html>
