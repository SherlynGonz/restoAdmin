<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon" href="./assets/img/favicon.png">
    <title>La Llama Grill</title> </head>
<body>

    <header>
        <div class="container nav-container">
            <a href="../index.php" class="logo">
                <img src="assets/img/logo_header.png" alt="La Llama Grill Logo">
                <img src="assets/img/Imagen4.png">
            </a>
            
            <nav>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="/index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                            <i class="fas fa-house"></i> <span>Inicio</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="page/menu.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'menu.php' ? 'active' : '' ?>">
                            <i class="fas fa-utensils"></i> <span>Menú</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/page/reservas.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'reservas.php' ? 'active' : '' ?>">
                            <i class="fas fa-calendar-days"></i> <span>Reservas</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/page/contacto.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'contacto.php' ? 'active' : '' ?>">
                            <i class="fas fa-envelope"></i> <span>Contacto</span>
                        </a>
                    </li>

                </ul>

                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </nav>
        </div>
    </header>

    <div class="nav-overlay"></div>

    <script src="assets/js/script.js"></script>
</body>
</html>