document.addEventListener('DOMContentLoaded', () => {
    const carouselSlides = document.querySelectorAll('.carousel-slide');
    const prevButton = document.querySelector('.carousel-btn.prev');
    const nextButton = document.querySelector('.carousel-btn.next');
    let currentSlideIndex = 0;

    // -------------------
    // FUNÇÃO DO CARROSSEL
    // -------------------
    function showSlide(index) {
        carouselSlides.forEach(slide => {
            slide.classList.remove('active');
            slide.style.opacity = '0';
            slide.style.zIndex = '1';
        });

        if (carouselSlides[index]) {
            carouselSlides[index].classList.add('active');
            carouselSlides[index].style.opacity = '1';
            carouselSlides[index].style.zIndex = '10';
        }
    }

    function nextSlide() {
        currentSlideIndex++;
        if (currentSlideIndex >= carouselSlides.length) {
            currentSlideIndex = 0;
        }
        showSlide(currentSlideIndex);
    }

    function prevSlide() {
        currentSlideIndex--;
        if (currentSlideIndex < 0) {
            currentSlideIndex = carouselSlides.length - 1;
        }
        showSlide(currentSlideIndex);
    }

    if (nextButton) {
        nextButton.addEventListener('click', nextSlide);
    }
    if (prevButton) {
        prevButton.addEventListener('click', prevSlide);
    }

    if (carouselSlides.length > 0) {
        showSlide(currentSlideIndex);
    }

    // -------------------
    // FUNÇÃO DO POPUP
    // -------------------
    window.showPopup = function(message) {
        const popupOverlay = document.getElementById("error-popup");
        const popupMessage = document.getElementById("popup-message");
        popupMessage.textContent = message;
        popupOverlay.style.display = "flex";
    }

    window.closePopup = function() {
        document.getElementById("error-popup").style.display = "none";
    }
});
