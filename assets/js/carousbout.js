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