// /assets/js/script.js

document.addEventListener('DOMContentLoaded', function() {

    
    // /assets/js/script.js
const video = document.getElementById('flameVideo');
    const canvas = document.getElementById('colorCanvas');
    
    // Solo ejecutamos si encontramos el video y el canvas
    if (video && canvas) {
        const ctx = canvas.getContext('2d', { willReadFrequently: true });

        // Hacemos el canvas súper pequeño para un rendimiento máximo.
        // ¡1x1 píxel es suficiente para sacar el color promedio!
        canvas.width = 1;
        canvas.height = 1;

        const updateBackgroundColor = () => {
            // 1. Dibujamos el cuadro actual del video en nuestro canvas de 1x1
            ctx.drawImage(video, 0, 0, 1, 1);

            // 2. Leemos la información de color de ese único píxel
            const pixelData = ctx.getImageData(0, 0, 1, 1).data;
            const r = pixelData[0];
            const g = pixelData[1];
            const b = pixelData[2];

            // 3. Creamos un degradado radial sutil con el color promedio
            const dynamicColor = `radial-gradient(circle at 50% 50%, rgba(${r}, ${g}, ${b}, 0.25), var(--dark-bg) 70%)`;

            // 4. Actualizamos la variable CSS en el body
            document.body.style.setProperty('--dynamic-bg-color', dynamicColor);

            // 5. Repetimos el proceso para el siguiente cuadro de animación
            requestAnimationFrame(updateBackgroundColor);
        };

        // Esperamos a que el video pueda empezar a reproducirse para iniciar
        video.addEventListener('canplay', updateBackgroundColor);
    }
// ========================================
// 1. NAVEGACIÓN MÓVIL (HAMBURGER)
// ========================================
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');
const navOverlay = document.querySelector('.nav-overlay'); // <-- 1. Selecciona el overlay

if (hamburger && navMenu && navOverlay) { // <-- 2. Asegúrate de que el overlay exista
    
    // Función para CERRAR el menú (para no repetir código)
    const closeMenu = () => {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
        navOverlay.classList.remove('active'); // <-- También oculta el overlay
    };

    // Al hacer clic en la hamburguesa, se muestra/oculta todo
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
        navOverlay.classList.toggle('active'); // <-- 3. Muestra/oculta el overlay
    });

    // Al hacer clic en un enlace del menú, se cierra todo
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', closeMenu);
    });
    
    // Al hacer clic en el overlay (fuera del menú), se cierra todo
    navOverlay.addEventListener('click', closeMenu); // <-- 4. ¡AQUÍ ESTÁ LA MAGIA!
}

    // ========================================
    // 2. HEADER CON SCROLL
    // ========================================
    const header = document.querySelector('header');
    if(header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    // ========================================
    // 3. CARRUSEL DE IMÁGENES HERO
    // ========================================
    const slides = document.querySelectorAll('.carousel-slide');
    const dotsContainer = document.querySelector('.carousel-dots');
    
    if (slides.length > 0 && dotsContainer) {
        let currentSlide = 0;
        const slideInterval = 5000; // 5 segundos

        // Crear puntos de navegación
        slides.forEach((slide, index) => {
            const dot = document.createElement('div');
            dot.classList.add('dot');
            if (index === 0) dot.classList.add('active');
            dot.addEventListener('click', () => {
                showSlide(index);
                // Reiniciar el intervalo para que el usuario tenga tiempo antes del siguiente slide
                clearInterval(autoSlide);
                autoSlide = setInterval(nextSlide, slideInterval);
            });
            dotsContainer.appendChild(dot);
        });

        const dots = document.querySelectorAll('.dot');

        function showSlide(n) {
            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');
            currentSlide = (n + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        // Iniciar carrusel automático
        let autoSlide = setInterval(nextSlide, slideInterval);
    }

    // ========================================
    // 4. ANIMACIÓN DE SCROLL (FADE IN)
    // ========================================
    const fadeElements = document.querySelectorAll('.fade-in');
    if(fadeElements.length > 0) {
        const appearOptions = {
            threshold: 0.2,
            rootMargin: "0px 0px -50px 0px"
        };

        const appearOnScroll = new IntersectionObserver(function(entries, observer) {
            entries.forEach(entry => {
                if (!entry.isIntersecting) {
                    return;
                } else {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, appearOptions);

        fadeElements.forEach(element => {
            appearOnScroll.observe(element);
        });
    }

    // ========================================
    // 5. MARCAR ENLACE ACTIVO EN NAVEGACIÓN
    // ========================================
    const currentPage = window.location.pathname.split("/").pop() || 'index.html';
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage) {
            link.classList.add('active');
        }
    });

});