<?php
include 'includes/conexion.php';
session_start();



if (isset($_GET['mesa'])) {
    $numero_mesa = $_GET['mesa'];
} else {
    $numero_mesa = 'Desconocida'; 
}




function obtenerNavegacion($conexion) {
    $nav_items = array();
    $sql = "SELECT seccion_nav, href_nav FROM nav_info ORDER BY id_nav";
    $resultado = $conexion->query($sql);
    
    if ($resultado->num_rows > 0) {
        while($fila = $resultado->fetch_assoc()) {
            $nav_items[] = $fila;
        }
    }
    return $nav_items;
}


//OBTENER LAS SECCIONES CON PLATILLOS--------
function obtenerSeccionesConPlatillos($conexion) {
    $secciones = array();
    
    $sql_secciones = "SELECT id_seccion, name_seccion, img_seccion FROM secciones ORDER BY id_seccion";
    $resultado_secciones = $conexion->query($sql_secciones);
    
    if ($resultado_secciones->num_rows > 0) {
        while($seccion = $resultado_secciones->fetch_assoc()) {




$sql_platillos = "SELECT id_platillo, name_platillo, descripcion_platillo, precio_platillo, img_platillo, ingredientes_platillo 
                             FROM platillos 
                             WHERE id_seccion = ? AND visible = 1 
                             ORDER BY id_platillo";



            $stmt = $conexion->prepare($sql_platillos);
            $stmt->bind_param("i", $seccion['id_seccion']);
            $stmt->execute();
            $resultado_platillos = $stmt->get_result();
            

            $platillos = array();
            if ($resultado_platillos->num_rows > 0) {
                while($platillo = $resultado_platillos->fetch_assoc()) {


                    // Decodificar ingredientes JSON
                    if ($platillo['ingredientes_platillo']) {
                        $platillo['ingredientes_array'] = json_decode($platillo['ingredientes_platillo'], true);
                    } else {
                        $platillo['ingredientes_array'] = array();
                    }
                    $platillos[] = $platillo;


                }
            }
            
            $seccion['platillos'] = $platillos;
            $secciones[] = $seccion;
        }
    }
    
    return $secciones;
}

$navegacion = obtenerNavegacion($conexion);
$secciones_con_platillos = obtenerSeccionesConPlatillos($conexion);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú - La Llama Grill</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="icon" href="../assets/img/Imagen1.png" type="image/png">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* Estilos adicionales para la animación del badge */
        .mesa-badge {
            display: none;
            transition: opacity 0.3s ease, transform 0.3s ease;
            opacity: 1;
            transform: translateY(0);
        }
        
        .mesa-badge.hidden {
            opacity: 0;
            transform: translateY(-10px);
            pointer-events: none;
        }

        /* ESTILOS PARA EL BOTÓN DE VER PEDIDOS (TIPO PÍLDORA) */
    .ver-pedidos-btn {
        position: fixed;
        /* Posición ajustada para estar encima del badge de la mesa */
        bottom: 25px; 
        right: 20px;
        
        /* Estilo de la píldora */
        background-color: var(--primary-color);
        color: var(--text-light);
        padding: 12px 20px;
        border-radius: 50px; /* Esto crea la forma de píldora */
        
        /* Organización del contenido (icono + texto) */
        display: flex;
        align-items: center;
        gap: 10px; /* Espacio entre el ícono y el texto */
        
        /* Otros estilos */
        font-family: var(--font-sans);
        font-weight: 500;
        font-size: 1rem;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        z-index: 999;
        transition: all 0.3s ease;
    }

    .ver-pedidos-btn:hover {
        background-color: var(--secondary-color);
        transform: translateY(-5px); /* Eleva el botón sutilmente */
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.5);
    }

    /* La clase para ocultarlo sigue funcionando igual */
    .ver-pedidos-btn.hidden {
        opacity: 0;
        transform: scale(0.5);
        pointer-events: none;
    }

/* ESTILOS PARA EL TOOLTIP (MENSAJE) DENTRO DEL BOTÓN */
.pedidos-tooltip {
    position: absolute; /* Se posiciona relativo al botón */
    right: 100%;      /* Lo empuja a la izquierda del botón */
    margin-right: 15px; /* Le da un espacio */
    /* Apariencia del mensaje */
    background-color: #fff;
    color: var(--primary-color, #000); /* Usa tu color primario o negro como fallback */
    padding: 10px 15px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    font-family: var(--font-sans);
    font-weight: 500;
    white-space: nowrap; /* Evita que el texto se rompa en varias líneas */
    
    /* Estado inicial (oculto) para la animación */
    /* Estado inicial (oculto) para la animación */
    opacity: 0;
    pointer-events: none; /* No interfiere con el clic */
    transition: opacity 0.4s ease, transform 0.4s ease;
}

/* Estado visible del tooltip (se activa con JS) */
.pedidos-tooltip.visible {
    opacity: 1;
    transform: translateY(-50%) translateX(0); /* Vuelve a su posición final */
}
/* ======================================== */
/* ESTILOS RESPONSIVE PARA MÓVILES          */
/* ======================================== */
@media (max-width: 768px) {

    /* Ajusta el botón para que no sea tan grande en pantallas pequeñas */
    .ver-pedidos-btn {
        padding: 10px 18px; /* Un poco más pequeño */
        font-size: 0.9rem;  /* Texto ligeramente más pequeño */
        right: 15px;        /* Un poco más de espacio desde el borde */
        bottom: 20px;
    }

    /* Aquí está la clave: reposicionamos el tooltip */
    .pedidos-tooltip {
        /* Lo movemos arriba del botón en lugar de a la izquierda */
        bottom: 110%;  /* Se posiciona por encima del botón */
        right: 75%;    /* Lo centramos horizontalmente respecto al botón */
        transform: translateX(50%); /* Ajuste fino para el centrado perfecto */
        
        /* Reseteamos los márgenes y transformaciones de la versión de escritorio */
        margin-right: 0;
        top: auto;
        
        /* Ajustamos la animación para la nueva posición */
        opacity: 0;
        transform: translateX(50%) translateY(10px); /* Ahora se desliza desde abajo */
    }

    /* Estado visible del tooltip en móvil */
    .pedidos-tooltip.visible {
        opacity: 1;
        transform: translateX(50%) translateY(0); /* Vuelve a su posición final */
    }
}

    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main>
        <div class="page-header">
            <h1 class="section-title">Mesa <span><?php echo htmlspecialchars($numero_mesa); ?></span></h1>
        </div>
        <div class="mesa-badge">
            Mesa <?php echo htmlspecialchars($numero_mesa); ?>
        </div>

        <!-- Menú de Navegación Interna Dinámico -->
        <nav class="sticky-inner-nav">
            <ul>
                <?php foreach ($navegacion as $nav_item): ?>
                    <li><a href="<?php echo $nav_item['href_nav']; ?>"><?php echo htmlspecialchars($nav_item['seccion_nav']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <!-- Secciones del Menú Generadas Dinámicamente -->
        <?php foreach ($secciones_con_platillos as $seccion): ?>
            <section class="menu-section" id="<?php echo htmlspecialchars($seccion['name_seccion']); ?>">
                <div class="container">
                    <h2 class="menu-category-title">
                        <?php if ($seccion['img_seccion']): ?>
                            <img src="<?php echo $seccion['img_seccion']; ?>" alt="<?php echo htmlspecialchars($seccion['name_seccion']); ?>">
                        <?php else: ?>
                            <?php echo htmlspecialchars($seccion['name_seccion']); ?>
                        <?php endif; ?>
                    </h2>
                    <div class="menu-category">
                        <div class="menu-grid">
                            <?php foreach ($seccion['platillos'] as $platillo): ?>
                                <!-- En el bucle de platillos, modifica esta línea: -->
                                <div class="menu-item" 
                                    data-item-name="<?php echo htmlspecialchars($platillo['name_platillo']); ?>"
                                    data-platillo-id="<?php echo $platillo['id_platillo']; ?>">
                                    <div class="menu-img">
                                        <img src="<?php echo $platillo['img_platillo'] ?: 'https://images.unsplash.com/photo-1600891964092-4316c288032e?q=80&w=2070&auto=format&fit=crop'; ?>" alt="<?php echo htmlspecialchars($platillo['name_platillo']); ?>">
                                    </div>
                                    <div class="menu-content">
                                        <h3 class="menu-item-title"><?php echo htmlspecialchars($platillo['name_platillo']); ?></h3>
                                        <p class="menu-item-desc"><?php echo htmlspecialchars($platillo['descripcion_platillo']); ?></p>
                                        <p class="menu-item-price">$<?php echo number_format($platillo['precio_platillo'], 2); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

    <div class="overlay"></div>

    <div class="menu-item-details"></div>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const pedidosTooltip = document.querySelector('.pedidos-tooltip');

    if (pedidosTooltip) {
        // Mostrar el tooltip 1 segundo después de que la página cargue
        setTimeout(() => {
            pedidosTooltip.classList.add('visible');

            // Ocultar el tooltip 3 segundos después de que apareció
            setTimeout(() => {
                pedidosTooltip.classList.remove('visible');
            }, 3000); // 3000 milisegundos = 3 segundos

        }, 1000); // 1000 milisegundos = 1 segundo
    }

        // ========================================
        // Efecto del menu en menu (MANTENIDO IGUAL)
        // ========================================
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.sticky-inner-nav a');
        

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const activeLink = document.querySelector(`.sticky-inner-nav a[href="#${entry.target.id}"]`);
                    navLinks.forEach(link => link.classList.remove('active'));
                    activeLink.classList.add('active');
                }
            });
        }, {
            threshold: 0.5
        });

        sections.forEach(section => observer.observe(section));

        // ========================================
        // SISTEMA DE DETALLES DINÁMICO (MODIFICADO)
        // ========================================
        
        // Función para obtener datos del platillo desde el HTML
        function getMenuItemData(menuItem) {
            return {
                id: menuItem.dataset.platilloId,
                name: menuItem.querySelector('.menu-item-title').textContent.trim(),
                image: menuItem.querySelector('.menu-img img').src,
                price: menuItem.querySelector('.menu-item-price').textContent.trim(),
                description: menuItem.querySelector('.menu-item-desc').textContent.trim(),
                ingredients: JSON.parse(menuItem.dataset.ingredients || '[]')
            };
        }

        function showMenuItemDetails(menuItem) {
            const itemData = getMenuItemData(menuItem);
            const detailsContainer = document.querySelector('.menu-item-details');
            const overlay = document.querySelector('.overlay');
            const mesaBadge = document.querySelector('.mesa-badge');

            // Ocultar el badge de la mesa con animación
            if (mesaBadge) {
                mesaBadge.classList.add('hidden');
            }

            // Obtener el número de mesa desde el badge
            let numeroMesa = '';
            if (mesaBadge) {
                numeroMesa = mesaBadge.textContent.replace('Mesa', '').trim(); // solo el número
            }

            
            const detailsHTML = `
            <div class="details-container">
                <div class="close-details">&times;</div>
                <div class="details-content">
                    <div class="details-image">
                        <img src="${itemData.image}" alt="${itemData.name}">
                    </div>
                    <div class="details-text">
                        <h3>${itemData.name}</h3>
                        <p class="details-price">${itemData.price}</p>
                        <p class="details-description">${itemData.description}</p>
                        
                        <!-- Quantity Selector -->
                        <div class="quantity-selector">
                            <label for="quantity">Cantidad:</label>
                            <div class="quantity-controls">
                                <button type="button" class="quantity-btn" data-action="decrease">-</button>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" max="10" class="quantity-input">
                                <button type="button" class="quantity-btn" data-action="increase">+</button>
                            </div>
                        </div>
                        
                        <a href="./page/realizar_pedido.php?mesa=${numeroMesa}&platillo=${itemData.id}&cantidad=1" 
                        class="btn reserve-btn" id="order-btn">
                            Pedir en Mesa ${numeroMesa}
                        </a>
                        
                        ${itemData.ingredients.length > 0 ? `
                        <div class="details-ingredients">
                            <h4>Ingredientes Clave</h4>
                            <div class="ingredients-list">
                                ${itemData.ingredients.map(ingredient => 
                                    `<span class="ingredient-tag">${ingredient}</span>`
                                ).join('')}
                            </div>
                        </div>
                        ` : ''}
                    </div>
                </div>
            </div>
            `;

            // Add quantity control functionality
            setTimeout(() => {
    const detailsContainer = document.querySelector('.menu-item-details');
    const quantityInput = detailsContainer.querySelector('#quantity');
    const decreaseBtn = detailsContainer.querySelector('[data-action="decrease"]');
    const increaseBtn = detailsContainer.querySelector('[data-action="increase"]');
    const orderBtn = detailsContainer.querySelector('#order-btn');

    // 🔹 Función para actualizar el link
    function updateOrderLink() {
        const currentQuantity = quantityInput.value;
        const currentUrl = orderBtn.href.split('?')[0];
        orderBtn.href = `${currentUrl}?mesa=${numeroMesa}&platillo=${itemData.id}&cantidad=${currentQuantity}`;
    }

    // 🔹 Listeners que no se acumulan
    decreaseBtn.onclick = () => {
        let currentValue = parseInt(quantityInput.value);
        if (currentValue > 1) {
            quantityInput.value = currentValue - 1;
            updateOrderLink();
        }
    };

    increaseBtn.onclick = () => {
        let currentValue = parseInt(quantityInput.value);
        if (currentValue < 10) {
            quantityInput.value = currentValue + 1;
            updateOrderLink();
        }
    };

    quantityInput.onchange = () => {
        let value = parseInt(quantityInput.value);
        if (value < 1) quantityInput.value = 1;
        if (value > 10) quantityInput.value = 10;
        updateOrderLink();
    };
}, 100);


            detailsContainer.innerHTML = detailsHTML;
            
            overlay.classList.add('active');
            detailsContainer.classList.add('active');
            
            detailsContainer.querySelector('.close-details').addEventListener('click', hideMenuItemDetails);
            overlay.addEventListener('click', hideMenuItemDetails);
        }

        function hideMenuItemDetails() {
            const detailsContainer = document.querySelector('.menu-item-details');
            const overlay = document.querySelector('.overlay');
            const mesaBadge = document.querySelector('.mesa-badge');

            // Mostrar el badge de la mesa con animación
            if (mesaBadge) {
                mesaBadge.classList.remove('hidden');
            }

            if (detailsContainer) detailsContainer.classList.remove('active');
            if (overlay) overlay.classList.remove('active');
        }

        // ========================================
        // EVENT LISTENERS (MODIFICADO PARA CONTENIDO DINÁMICO)
        // ========================================
        
        // Usar event delegation para manejar clicks en items del menú
        document.addEventListener('click', function(e) {
            const menuItem = e.target.closest('.menu-item');
            if (menuItem) {
                showMenuItemDetails(menuItem);
            }
        });

        // También mantener el listener original para compatibilidad
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function() {
                showMenuItemDetails(this);
            });
        });
    });
        </script>
<a href="./page/ver_pedidos.php?mesa=<?php echo urlencode($numero_mesa); ?>" class="ver-pedidos-btn" title="Ver mis pedidos">
    <span class="pedidos-tooltip">¡Presiona para ver tus pedidos!</span>

    <i class="fa-solid fa-receipt"></i>
    <span>Ver mis Pedidos</span>
</a>

</body>
</html>