<?php
include '../includes/conexion.php';
session_start();

// Obtener datos del pedido
$id_mesa = $_GET['mesa'] ?? '';
$id_platillo = $_GET['platillo'] ?? '';
$cantidad = $_GET['cantidad'] ?? 1;

$cantidad = max(1, min(10, intval($cantidad)));

// Validar que existan los datos necesarios
if (empty($id_mesa) || empty($id_platillo)) {
    die("Datos incompletos para realizar el pedido.");
}

// --- BLOQUE ELIMINADO ---
// Ya no necesitamos buscar el id_mesa en la base de datos,
// porque vamos a guardar directamente el id_mesa.

// Obtener información del platillo
$sql_platillo = "SELECT * FROM platillos WHERE id_platillo = ?";
$stmt_platillo = $conexion->prepare($sql_platillo);
$stmt_platillo->bind_param("i", $id_platillo);
$stmt_platillo->execute();
$result_platillo = $stmt_platillo->get_result();
$platillo = $result_platillo->fetch_assoc();

if (!$platillo) {
    die("Platillo no encontrado.");
}

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre_cliente = $_POST['nombre_cliente'] ?? '';
    $notas_pedido = $_POST['notas_pedido'] ?? '';
    
    // --- CÓDIGO MODIFICADO ---
    // 1. Se inserta en la columna `id_mesa` de la tabla `pedidos`.
    $sql_insert = "INSERT INTO pedidos (id_mesa, id_platillo, cantidad, nombre_cliente, notas_pedido, estado_pedido) 
                   VALUES (?, ?, ?, ?, ?, 'pendiente')";
    $stmt_insert = $conexion->prepare($sql_insert);
    
    // 2. Se usa la variable $id_mesa (tipo string 's') en lugar de $id_mesa.
    $stmt_insert->bind_param("sisss", $id_mesa, $id_platillo, $cantidad, $nombre_cliente, $notas_pedido);
    
    if ($stmt_insert->execute()) {
        $mensaje_exito = "¡Pedido realizado con éxito!";

        // Preparamos los datos para guardar en el Local Storage del navegador
        $pedido_para_storage = [
            'nombre_platillo' => $platillo['name_platillo'],
            'img_platillo' => $platillo['img_platillo'] ?: 'https://images.unsplash.com/photo-1600891964092-4316c288032e?q=80&w=2070&auto=format&fit=crop',
            'cantidad' => $cantidad,
            'precio_total' => $platillo['precio_platillo'] * $cantidad,
            'mesa' => $id_mesa,
            'cliente' => $nombre_cliente,
            'notas' => $notas_pedido,
            'timestamp' => time()
        ];
?>

    <script>
        try {
            const nuevoPedido = <?php echo json_encode($pedido_para_storage); ?>;
            let misPedidos = JSON.parse(localStorage.getItem('mis_pedidos')) || [];
            misPedidos.push(nuevoPedido);
            localStorage.setItem('mis_pedidos', JSON.stringify(misPedidos));
        } catch (error) {
            console.error("Error al guardar el pedido en el almacenamiento local:", error);
        }
    </script>

<?php
    } else {
        $mensaje_error = "Error al realizar el pedido. Intenta nuevamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realizar Pedido - La Llama Grill</title>
    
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
            <h1 class="section-title">Realizar <span>Pedido</span></h1>
        </div>
        
        <section class="section form-section">
            <div class="container">
                <div class="form-container">
                    
                    <?php if (isset($mensaje_exito)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <?php echo $mensaje_exito; ?>
                            <br>
                            <a href="../mesa_front.php?mesa=<?php echo htmlspecialchars($id_mesa); ?>" class="btn" style="margin-top: 15px;">
                                Hacer otro pedido
                            </a>
                        </div>
                    <?php elseif (isset($mensaje_error)): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo $mensaje_error; ?>
                        </div>
                    <?php else: ?>
                    
                    <div class="pedido-resumen">
                        <h3>Resumen del Pedido</h3>
                        <div class="resumen-content">
                            <div class="resumen-imagen">
                                <img src="<?php echo htmlspecialchars($platillo['img_platillo'] ?: 'https://images.unsplash.com/photo-1600891964092-4316c288032e?q=80&w=2070&auto=format&fit=crop'); ?>" 
                                     alt="<?php echo htmlspecialchars($platillo['name_platillo']); ?>">
                            </div>
                            <div class="resumen-info">
                                <h4><?php echo htmlspecialchars($platillo['name_platillo']); ?></h4>
                                <p class="resumen-desc"><?php echo htmlspecialchars($platillo['descripcion_platillo']); ?></p>
                                <p class="resumen-precio">$<?php echo number_format($platillo['precio_platillo'], 2); ?></p>
                                <p class="resumen-mesa"><strong>Mesa:</strong> <?php echo htmlspecialchars($id_mesa); ?></p>
                                <p class="resumen-cantidad"><strong>Cantidad:</strong> 
    <?php echo htmlspecialchars($cantidad); ?>
</p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="nombre_cliente">Nombre del Cliente</label>
                                <input type="text" id="nombre_cliente" name="nombre_cliente" required 
                                       placeholder="Ingresa tu nombre">
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="notas_pedido">Notas Especiales (Opcional)</label>
                                <textarea id="notas_pedido" name="notas_pedido" 
                                          placeholder="Ej: Sin picante, extra de queso, bien cocido, etc." 
                                          rows="4"></textarea>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <a href="../mesa_front.php?mesa=<?php echo htmlspecialchars($id_mesa); ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver al Menú
                            </a>
                            <button type="submit" class="btn">
                                <i class="fas fa-check"></i> Confirmar Pedido
                            </button>
                        </div>
                    </form>
                    
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script src="../assets/js/script.js"></script>
</body>
</html>