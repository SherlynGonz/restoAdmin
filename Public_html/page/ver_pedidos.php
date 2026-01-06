<?php 
include '../includes/conexion.php'; 

// Obtenemos explícitamente el número de mesa desde la URL
$numero_mesa = $_GET['mesa'] ?? '';

// Preparamos la URL para el botón "Volver". Si por alguna razón no hay mesa, va al inicio.
$url_volver = !empty($numero_mesa) ? '../mesa_front.php?mesa=' . htmlspecialchars($numero_mesa) : '../index.php';
$texto_volver = !empty($numero_mesa) ? 'Volver al Menú' : 'Volver al Inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Pedidos - La Llama Grill</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="../assets/img/Imagen1.png" type="image/png">
    <style>

/* ======================================== */
/*    ESTILOS COMPLETOS PARA EL PEDIDO     */
/* ======================================== */

/* Estilo para la tarjeta completa del pedido */
.pedido-resumen {
    background-color: var(--dark-bg);
    border-radius: 12px;
    border-left: 5px solid var(--primary-color);
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.pedido-resumen:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.5), 0 0 15px rgba(236, 82, 33, 0.3);
}

/* Título "Pedido para: ..." */
.pedido-resumen h3 {
    font-family: var(--font-serif);
    color: var(--primary-color);
    font-size: 1.5em;
    margin-top: 0;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--wood-bg);
}

/* Contenedor de imagen e info */
.resumen-content {
    display: flex;
    align-items: flex-start;
    gap: 20px;
}

.resumen-imagen img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid var(--wood-bg);
}

.resumen-info {
    flex: 1;
}

/* Nombre del platillo */
.resumen-info h4 {
    font-family: var(--font-serif);
    color: var(--text-light);
    font-size: 1.3em;
    margin-top: 0;
    margin-bottom: 15px;
}

/* Párrafos de detalles (Mesa, Cantidad, etc.) */
.resumen-info p {
    font-family: var(--font-sans);
    color: var(--text-light);
    margin: 0 0 10px 0;
    font-size: 1em;
}

.resumen-info p strong {
    color: var(--text-muted);
    font-weight: 500;
    min-width: 120px;
    display: inline-block;
}

/* Estilos para el Tiempo de Espera */
.resumen-tiempo-espera .tiempo-valor {
    display: inline-block;
    background-color: var(--wood-bg);
    color: var(--secondary-color);
    font-weight: 600;
    font-family: var(--font-sans);
    padding: 5px 12px;
    border-radius: 20px;
    border: 1px solid var(--primary-color);
    min-width: 120px;
    text-align: center;
    transition: all 0.3s ease;
}

.resumen-tiempo-espera .tiempo-valor:hover {
    background-color: var(--primary-color);
    color: var(--text-light);
    transform: scale(1.05);
}

/* Estilo especial para el precio */
.resumen-precio {
    font-size: 1.2em !important;
    font-weight: 600;
    color: var(--secondary-color) !important;
    margin-top: 15px !important;
}
    </style>
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <main>
        <div class="page-header">
            <h1 class="section-title">Mis <span>Pedidos</span></h1>
        </div>
        
        <section class="section">
            <div class="container">
                <div id="pedidos-container">
                    </div>
            </div>
        </section>
    </main>

    <?php include '../includes/footer.php'; ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('pedidos-container');
        const ahora = Math.floor(Date.now() / 1000);
        const UNA_HORA_EN_SEGUNDOS = 3600;

        try {
            let misPedidos = JSON.parse(localStorage.getItem('mis_pedidos')) || [];
            const pedidosValidos = misPedidos.filter(p => (ahora - p.timestamp) < UNA_HORA_EN_SEGUNDOS);
            
            localStorage.setItem('mis_pedidos', JSON.stringify(pedidosValidos));

            if (pedidosValidos.length === 0) {
                container.innerHTML = `
                    <div class="alert alert-info" style="text-align: center;">
                        <i class="fas fa-info-circle"></i>
                        No tienes pedidos recientes en este dispositivo.
                        <br><br>
                        <a href="<?php echo $url_volver; ?>" class="btn">
                            <i class="fas fa-arrow-left"></i> <?php echo $texto_volver; ?>
                        </a>
                    </div>
                `;
            } else {
                pedidosValidos.reverse().forEach(pedido => {
                    const horaPedido = new Date(pedido.timestamp * 1000).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: true });

                    let notasHTML = '';
                    if (pedido.notas && pedido.notas.trim() !== '') {
                        notasHTML = `<p class="resumen-notas"><strong>Notas:</strong> ${escapeHTML(pedido.notas)}</p>`;
                    }

                    // AÑADIMOS data-timestamp para identificar cada pedido
                    const pedidoHTML = `
                        <div class="pedido-resumen" data-timestamp="${pedido.timestamp}" style="margin-bottom: 30px;">
                            <h3>Pedido para: ${escapeHTML(pedido.cliente)}</h3>
                            <div class="resumen-content">
                                <div class="resumen-imagen">
                                    <img src="${escapeHTML(pedido.img_platillo)}" alt="${escapeHTML(pedido.nombre_platillo)}">
                                </div>
                                <div class="resumen-info">
                                    <h4>${escapeHTML(pedido.nombre_platillo)}</h4>
                                    <p class="resumen-mesa"><strong>Mesa:</strong> ${escapeHTML(pedido.mesa)}</p>
                                    <p class="resumen-cantidad"><strong>Cantidad:</strong> ${pedido.cantidad}</p>
                                    <p class="resumen-hora"><strong>Hora del Pedido:</strong> ${horaPedido}</p>
                                    <p class="resumen-tiempo-espera"><strong>Tiempo transcurrido:</strong> <span class="tiempo-valor">Calculando...</span></p>
                                    ${notasHTML}
                                    <p class="resumen-precio"><strong>Total:</strong> $${parseFloat(pedido.precio_total).toFixed(2)}</p>
                                </div>
                            </div>
                        </div>
                    `;
                    container.innerHTML += pedidoHTML;
                });

                container.innerHTML += `
                    <div class="form-actions" style="justify-content: center; margin-top: 30px;">
                        <a href="<?php echo $url_volver; ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> <?php echo $texto_volver; ?>
                        </a>
                    </div>
                `;
                
                // INICIAMOS EL ACTUALIZADOR DE TIEMPO
                iniciarContadores();
            }
        } catch (error) {
            console.error("Error al cargar los pedidos:", error);
            container.innerHTML = `<div class="alert alert-error">Ocurrió un error al cargar tus pedidos.</div>`;
        }
    });

    // NUEVA FUNCIÓN: Se encarga de actualizar los contadores cada segundo
    function iniciarContadores() {
        // Seleccionamos todos los elementos de pedido que tienen un timestamp
        const todosLosPedidosDivs = document.querySelectorAll('.pedido-resumen[data-timestamp]');

        function actualizarTiempos() {
            const ahora = Math.floor(Date.now() / 1000);

            todosLosPedidosDivs.forEach(div => {
                const timestamp = parseInt(div.dataset.timestamp, 10);
                const segundosTranscurridos = ahora - timestamp;
                
                // Evitamos mostrar tiempos negativos si hay desincronización de reloj
                if (segundosTranscurridos < 0) return;

                const minutos = Math.floor(segundosTranscurridos / 60);
                const segundos = segundosTranscurridos % 60;
                
                // Formateamos para que siempre tenga dos dígitos (01, 02, etc.)
                const segundosFormateados = segundos.toString().padStart(2, '0');
                
                const tiempoTexto = `${minutos} min, ${segundosFormateados} seg`;

                // Buscamos el span específico dentro de este pedido y lo actualizamos
                const spanTiempo = div.querySelector('.tiempo-valor');
                if (spanTiempo) {
                    spanTiempo.textContent = tiempoTexto;
                }
            });
        }

        // Llamamos a la función una vez al inicio para que no haya retraso
        actualizarTiempos(); 
        // Y luego la configuramos para que se ejecute cada segundo
        setInterval(actualizarTiempos, 1000);
    }

    function escapeHTML(str) {
        const p = document.createElement('p');
        p.appendChild(document.createTextNode(str));
        return p.innerHTML;
    }
    </script>

    <script src="../assets/js/script.js"></script>
</body>
</html>