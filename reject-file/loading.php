<!-- loading.php -->
<div id="loading" class="loading">
    <div class="popup">
        <img src="./assets/images/logo.jpg" alt="Loading..." />
        <div class="loading-bar"></div> <!-- Elemen garis loading -->
    </div>
</div>

<style>
    .loading {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(255, 255, 255, 100); /* Mengatur opacity background */
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        opacity: 1; /* Ini tidak mempengaruhi background, hanya elemen itu sendiri */
    }

    .popup {
        animation: pop-fade 2s infinite; /* Atur durasi dan loop animasi */
        text-align: center; /* Menyelaraskan konten di tengah */
    }

    @keyframes pop-fade {
        0% {
            transform: scale(0.5); /* Skala awal 50% */
            opacity: 0;
        }
        50% {
            transform: scale(1); /* Skala penuh 100% */
            opacity: 1;
        }
        100% {
            transform: scale(0.5); /* Kembali ke skala 50% */
            opacity: 0;
        }
    }

    .popup img {
        width: 150px; /* Atur lebar gambar sesuai kebutuhan */
        height: auto; /* Menjaga rasio aspek */
        max-width: 100%; /* Gambar tidak lebih besar dari lebar kontainer */
    }

    .loading-bar {
        position: relative;
        width: 100%; /* Atur lebar garis loading */
        height: 5px; /* Atur tinggi garis loading */
        background-color: transparent; /* Membuat background transparan */
        overflow: hidden; /* Menyembunyikan bagian yang keluar dari kontainer */
        margin-top: 10px; /* Jarak antara gambar dan garis loading */
    }

    .loading-bar::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%; /* Memulai dari tengah */
        width: 100%;
        height: 100%;
        background-color: #34C759; /* Atur warna garis loading */
        animation: loading-bar 2s linear infinite; /* Atur animasi garis loading */
        transform: translateX(-50%); /* Menggeser ke kiri untuk memulai dari tengah */
    }

    @keyframes loading-bar {
        0% {
            transform: translateX(-50%) translateX(-100%); /* Mulai dari kiri luar */
        }
        50% {
            transform: translateX(-50%) translateX(0); /* Pergi ke tengah */
        }
        100% {
            transform: translateX(-50%) translateX(100%); /* Pergi ke kanan luar */
        }
    }
</style>

<script>
    // Memuat konten loading.html ke dalam elemen loading-container
    fetch('loading.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('loading-container').innerHTML = data;

            // Menyembunyikan elemen loading setelah durasi yang ditentukan
            setTimeout(() => {
                const loadingElement = document.getElementById('loading');
                loadingElement.style.display = 'none'; // Menyembunyikan elemen loading
            }, loadingDuration);
        })
        .catch(error => console.error('Error loading loading.php:', error));

              // Mengatur durasi loading
      const loadingDuration = 5000; // Durasi loading dalam milidetik (5 detik)
// Memuat konten loading.php ke dalam elemen loading-container
fetch('loading.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('loading-container').innerHTML = data;

            // Menyembunyikan elemen loading setelah durasi yang ditentukan
            setTimeout(() => {
                const loadingElement = document.getElementById('loading');
                loadingElement.style.display = 'none'; // Menyembunyikan elemen loading
            }, loadingDuration);
        })
        .catch(error => console.error('Error loading loading.php:', error));



</script>