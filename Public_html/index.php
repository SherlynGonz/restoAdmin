<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Llama Grill - Sabor que Une</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="stylesheet" href="assets/css/style.css">
        <link rel="icon" href="../assets/img/Imagen1.png" type="image/png">
<script src="https://cdn.jsdelivr.net/npm/tsparticles@2.12.0/tsparticles.bundle.min.js"></script>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main>
         <div id="tsparticles"></div>
        <section class="hero">
            <div class="carousel-slides">
                <div class="carousel-slide active" style="background-image: url('https://images.pexels.com/photos/262959/pexels-photo-262959.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');"></div>
                <div class="carousel-slide" style="background-image: url('https://images.pexels.com/photos/958545/pexels-photo-958545.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');"></div>
                <div class="carousel-slide" style="background-image: url('https://images.pexels.com/photos/1211887/pexels-photo-1211887.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');"></div>
            </div>

            <div class="hero-content">
                <h1 class="hero-title">Sabor que une <span>familias</span>.</h1>
                <p class="hero-subtitle">La auténtica parrilla, donde cada bocado es un momento para compartir.</p>
                <a href="reservas.php" class="btn">Reservar Ahora</a>
            </div>

            <div class="carousel-dots"></div>
        </section>

        <section id="about" class="diagonal-section">
            <div class="container diagonal-content fade-in">
                <div class="text-content">
                    <h2>Nuestra Esencia</h2>
                    <p>En La Llama Grill, el fuego es nuestro corazón. Nacimos de la pasión por la parrilla auténtica, esa que une a amigos y familias alrededor del sabor inconfundible de la carne a las brasas. Seleccionamos los mejores cortes y los ingredientes más frescos para que cada plato sea una celebración. Más que un restaurante, somos tu casa, un lugar cálido y amigable para crear recuerdos inolvidables.</p>
                    <a href="./page/menu.php" class="btn">Ver nuestro Menú</a>
                </div>
                 <div class="visual-content">
                    <img src="https://images.pexels.com/photos/3184183/pexels-photo-3184183.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="Ambiente familiar del restaurante" style="border-radius: 10px; box-shadow: 0 20px 40px rgba(0,0,0,0.4);">
                </div>
            </div>
        </section>

        <section id="story" class="diagonal-section right-aligned">
    <div class="container diagonal-content fade-in">
        <div class="text-content">
            <h2>El Espíritu de la Llama</h2>
            <p>Creemos en la magia del fuego. No es solo calor, es transformación. Es el espíritu que convierte un simple corte de carne en una experiencia jugosa y llena de sabor. Este espacio está dedicado a esa magia, donde pronto nuestra llama cobrará vida en tres dimensiones para darte la bienvenida.</p>
        </div>
        <div class="visual-content">
            <div id="model-3d-container" class="video-wrapper">
                <video id="flameVideo" autoplay muted loop playsinline crossOrigin="anonymous">
                    <source src="./assets/img/Multimedia1.mp4" type="video/mp4">
                    Tu navegador no soporta la reproducción de video.
                </video>
                
                <canvas id="colorCanvas" style="display: none;"></canvas>
            </div>
        </div>
    </div>
</section>


            </div>
        </section>

        <section id="gallery" class="section gallery-section">
            <div class="container">
                <h2 class="section-title fade-in">Platos <span>Estrella</span></h2>
                <div class="gallery-grid">
                    <div class="gallery-item fade-in" style="transition-delay: 0.1s;">
                        <img src="https://images.pexels.com/photos/1893555/pexels-photo-1893555.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Parrillada variada">
                        <div class="overlay-icon"><i class="fas fa-search-plus"></i></div>
                    </div>
                    <div class="gallery-item fade-in" style="transition-delay: 0.2s;">
                        <img src="https://images.pexels.com/photos/1633578/pexels-photo-1633578.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Hamburguesa artesanal">
                        <div class="overlay-icon"><i class="fas fa-search-plus"></i></div>
                    </div>
                    <div class="gallery-item fade-in" style="transition-delay: 0.3s;">
                        <img src="https://images.pexels.com/photos/361184/asparagus-steak-veal-steak-veal-361184.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Corte de carne premium">
                        <div class="overlay-icon"><i class="fas fa-search-plus"></i></div>
                    </div>
                    <div class="gallery-item fade-in" style="transition-delay: 0.4s;">
                        <img src="https://images.pexels.com/photos/2097090/pexels-photo-2097090.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Costillas BBQ">
                        <div class="overlay-icon"><i class="fas fa-search-plus"></i></div>
                    </div>
                </div>
            </div>
        </section>
        
    </main>
    <?php include 'includes/footer.php'; ?>

</body>
</html>