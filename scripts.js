document.addEventListener('DOMContentLoaded', () => {
    const carouselSlides = document.querySelectorAll('.carousel-slide');
    const prevButton = document.querySelector('.carousel-btn.prev');
    const nextButton = document.querySelector('.carousel-btn.next');
    let currentSlideIndex = 0;

    // Função para mostrar a slide atual
    function showSlide(index) {
        // Remove a classe 'active' de todas as slides primeiro
        carouselSlides.forEach(slide => {
            slide.classList.remove('active');
            slide.style.opacity = '0'; // Garante que a opacidade seja 0 antes de ativar
            slide.style.zIndex = '1';  // Z-index baixo para slides inativas
        });

        // Adiciona a classe 'active' e define a opacidade para 1 para a slide atual
        if (carouselSlides[index]) { // Verifica se a slide existe
            carouselSlides[index].classList.add('active');
            carouselSlides[index].style.opacity = '1';
            carouselSlides[index].style.zIndex = '10'; // Z-index alto para slide ativa
        }
    }

    // Função para a próxima slide
    function nextSlide() {
        currentSlideIndex++;
        if (currentSlideIndex >= carouselSlides.length) {
            currentSlideIndex = 0; // Volta para a primeira slide se chegar ao final
        }
        showSlide(currentSlideIndex);
    }

    // Função para a slide anterior
    function prevSlide() {
        currentSlideIndex--;
        if (currentSlideIndex < 0) {
            currentSlideIndex = carouselSlides.length - 1; // Vai para a última slide se estiver na primeira
        }
        showSlide(currentSlideIndex);
    }

    // Adiciona event listeners aos botões
    if (nextButton) {
        nextButton.addEventListener('click', nextSlide);
    }
    if (prevButton) {
        prevButton.addEventListener('click', prevSlide);
    }

    // Exibe a primeira slide ao carregar a página
    if (carouselSlides.length > 0) {
        showSlide(currentSlideIndex);
    }

    // Opcional: Auto-play do carrossel (descomente para ativar)
    // setInterval(nextSlide, 5000); // Troca de slide a cada 5 segundos
});