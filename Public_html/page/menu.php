<?php
include '../includes/conexion.php';
session_start();
// Función para obtener datos de navegación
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

// Función para obtener secciones con sus platillos
function obtenerSeccionesConPlatillos($conexion) {
    $secciones = array();
    
    // Obtener secciones visibles
    $sql_secciones = "SELECT id_seccion, name_seccion, img_seccion FROM secciones ORDER BY id_seccion";
    $resultado_secciones = $conexion->query($sql_secciones);
    
    if ($resultado_secciones->num_rows > 0) {
        while($seccion = $resultado_secciones->fetch_assoc()) {
            // Obtener platillos visibles para esta sección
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

// Obtener datos
$navegacion = obtenerNavegacion($conexion);
$secciones_con_platillos = obtenerSeccionesConPlatillos($conexion);

// Cerrar conexión (se cierra al final del script)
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
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main>
        <div class="page-header">
            <h1 class="section-title">Nuestro <span>Menú</span></h1>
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
                                <div class="menu-item" data-item-name="<?php echo htmlspecialchars($platillo['name_platillo']); ?>">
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

    <?php include '../includes/footer.php'; ?>

    <script src="../assets/js/script.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
                name: menuItem.querySelector('.menu-item-title').textContent.trim(),
                image: menuItem.querySelector('.menu-img img').src,
                price: menuItem.querySelector('.menu-item-price').textContent.trim(),
                description: menuItem.querySelector('.menu-item-desc').textContent.trim(),
                // Los ingredientes se manejarán desde PHP mediante data attributes
                ingredients: JSON.parse(menuItem.dataset.ingredients || '[]')
            };
        }

        function showMenuItemDetails(menuItem) {
            const itemData = getMenuItemData(menuItem);
            const detailsContainer = document.querySelector('.menu-item-details');
            const overlay = document.querySelector('.overlay');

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
            
            detailsContainer.innerHTML = detailsHTML;
            
            overlay.classList.add('active');
            detailsContainer.classList.add('active');
            
            detailsContainer.querySelector('.close-details').addEventListener('click', hideMenuItemDetails);
            overlay.addEventListener('click', hideMenuItemDetails);
        }

        function hideMenuItemDetails() {
            const detailsContainer = document.querySelector('.menu-item-details');
            const overlay = document.querySelector('.overlay');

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
</body>
</html>