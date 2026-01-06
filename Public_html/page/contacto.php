<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - La Llama Grill</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="../assets/img/Imagen1.png" type="image/png">
</head>
<body>

    <?php include '../includes/header.php'; ?>


    <main>
        <div class="page-header">
            <h1 class="section-title">Ponte en <span>Contacto</span></h1>
        </div>
        
        <section class="section">
            <div class="container">
                <div class="contact-grid">
                    <div class="contact-info">
                        <h3>Información</h3>
                         <ul>
                            <li>
                                <i class="fas fa-map-marker-alt"></i> 
                                <div>
                                    <strong>Dirección:</strong><br>
                                    Av. De las Américas y El Oro, Cuenca, Ecuador
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-phone"></i>
                                 <div>
                                    <strong>Teléfono:</strong><br>
                                    +593 99 123 4567
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-envelope"></i>
                                 <div>
                                    <strong>Email:</strong><br>
                                    contacto@llamagrill.com
                                </div>
                            </li>
                        </ul>
                         <h3>Horarios</h3>
                         <ul>
                             <li><i class="far fa-clock"></i>Lun - Jue: 12pm - 10pm</li>
                             <li><i class="far fa-clock"></i>Vie - Sáb: 12pm - 11pm</li>
                             <li><i class="far fa-clock"></i>Domingo: 12pm - 5pm</li>
                         </ul>
                         <div class="map-placeholder">
                            [ Espacio para el mapa de Google ]
                         </div>
                    </div>
                    <div class="contact-form">
                        <div class="form-container">
                            <form action="#">
                                <div class="form-group">
                                    <label for="name">Nombre</label>
                                    <input type="text" id="name" required>
                                </div>
                                 <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" required>
                                </div>
                                <div class="form-group">
                                    <label for="message">Mensaje</label>
                                    <textarea id="message" required></textarea>
                                </div>
                                <button type="submit" class="btn">Enviar Mensaje</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include '../includes/footer.php'; ?>


    <script src="../assets/js/script.js"></script>
</body>
</html>