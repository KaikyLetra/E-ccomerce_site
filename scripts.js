document.addEventListener('DOMContentLoaded', () => {

    // =============================
    // SEÇÃO 1 - CARROSSEL DE IMAGENS
    // =============================
    const carouselSlides = document.querySelectorAll('.carousel-slide');
    const prevButton = document.querySelector('.carousel-btn.prev');
    const nextButton = document.querySelector('.carousel-btn.next');
    let currentSlideIndex = 0;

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

    if (nextButton) nextButton.addEventListener('click', nextSlide);
    if (prevButton) prevButton.addEventListener('click', prevSlide);
    if (carouselSlides.length > 0) showSlide(currentSlideIndex);



    // =============================
    // SEÇÃO 2 - POPUP DE MENSAGEM (ERROS / ALERTAS)
    // =============================
    window.showPopup = function(message) {
        const popupOverlay = document.getElementById("error-popup");
        const popupMessage = document.getElementById("popup-message");
        popupMessage.textContent = message;
        popupOverlay.style.display = "flex";
    }

    window.closePopup = function() {
        document.getElementById("error-popup").style.display = "none";
    }



    // =============================
    // SEÇÃO 3 - CARRINHO DE COMPRAS
    // =============================
    const btnLimpar = document.querySelector(".btn-limpar");
    const btnFinalizar = document.querySelector(".btn-finalizar");
    const cartItems = document.querySelector(".cart-items");
    const totalElement = document.querySelector(".cart-summary span");

    function atualizarTotal() {
        if (!cartItems || !totalElement) return;
        const itens = cartItems.querySelectorAll(".cart-item");
        let total = 0;
        itens.forEach(item => {
            const precoText = item.querySelector(".cart-info p:last-child").innerText.replace("R$", "").trim();
            const preco = parseFloat(precoText);
            if (!isNaN(preco)) total += preco;
        });
        totalElement.textContent = `R$ ${total.toFixed(2)}`;
    }

    // Remove item individual
    if (cartItems) {
        cartItems.addEventListener("click", (e) => {
            if (e.target.classList.contains("btn-remove")) {
                e.target.closest(".cart-item").remove();
                atualizarTotal();
                if (cartItems.children.length === 0) mostrarCarrinhoVazio();
            }
        });
    }

    // Limpar carrinho
    if (btnLimpar) {
        btnLimpar.addEventListener("click", () => {
            if (confirm("Tem certeza que deseja limpar o carrinho?")) {
                cartItems.innerHTML = "";
                atualizarTotal();
                mostrarCarrinhoVazio();
            }
        });
    }

    function mostrarCarrinhoVazio() {
        const vazio = document.createElement("div");
        vazio.classList.add("empty-cart");
        vazio.textContent = "Seu carrinho está vazio 😢";
        cartItems.appendChild(vazio);
        totalElement.textContent = "R$ 0,00";
    }

    // Finalizar compra
    if (btnFinalizar) {
        btnFinalizar.addEventListener("click", () => {
            if (!cartItems || cartItems.children.length === 0 || cartItems.querySelector(".empty-cart")) {
                showPopup("⚠ O carrinho está vazio!");
            } else {
                showPopup("✅ Compra finalizada com sucesso!");
                cartItems.innerHTML = "";
                atualizarTotal();
                mostrarCarrinhoVazio();
            }
        });
    }

    atualizarTotal();
});
