<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0"/>
    <title>ALZA el ROHMAH: Peduli Anak Yatim dan Dhuafa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="../assets/js/loading.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
        /* CSS lainnya sesuai kebutuhan */
        
    </style>
</head>
<body class="bg-gray-100 text-gray-800">

    <!-- Konten loading akan dimuat di sini -->
    <div id="loading-container"></div>

    <h1>testing</h1>
    <script>
    // Fungsi untuk menampilkan loading
    function showLoading() {
        fetch('loading.php')
            .then(response => response.text())
            .then(data => {
                document.body.insertAdjacentHTML('afterbegin', data); // Menyisipkan loading di atas body

                // Menyembunyikan loading setelah durasi tertentu
                setTimeout(() => {
                    const loadingElement = document.getElementById('loading');
                    if (loadingElement) {
                        loadingElement.style.display = 'none';
                    }
                }, 5000); // Durasi loading 5 detik
            })
            .catch(error => console.error('Error loading loading.php:', error));
    }

    // Panggil fungsi saat halaman dimuat
    document.addEventListener('DOMContentLoaded', showLoading);
</script>
    <!-- Footer -->
</body>
</html>