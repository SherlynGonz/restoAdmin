<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservas - La Llama Grill</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        <link rel="icon" href="../assets/img/Imagen1.png" type="image/png">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php include '../includes/header.php'; ?>


    <main>
        <div class="page-header">
            <h1 class="section-title">Reserva tu <span>Mesa</span></h1>
        </div>
        
        <section class="section form-section">
            <div class="container">
                <div class="form-container">
                    <form action="#">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name">Nombre Completo</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Correo Electrónico</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Teléfono</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                             <div class="form-group">
                                <label for="people">Número de Personas</label>
                                <input type="number" id="people" name="people" min="1" max="20" required>
                            </div>
                             <div class="form-group">
                                <label for="date">Fecha</label>
                                <input type="date" id="date" name="date" required>
                            </div>
                             <div class="form-group">
                                <label for="time">Hora</label>
                                <input type="time" id="time" name="time" required>
                            </div>
                            <div class="form-group full-width">
                                <label for="requests">Solicitudes Especiales (Opcional)</label>
                                <textarea id="requests" name="requests" placeholder="Ej: Cumpleaños, silla para bebé, etc."></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn">Confirmar Reserva</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <?php include '../includes/footer.php'; ?>


    <script src="../assets/js/script.js"></script>
</body>
</html>