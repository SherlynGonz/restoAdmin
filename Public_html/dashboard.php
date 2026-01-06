<?php
ini_set('display_errors', 1); 
ini_set('log_errors', 1);
session_start();



//redirigir
if (!isset($_SESSION['id_usuario'])) {
    header('Location: ../login.php');
    exit; 
}
header("Access-Control-Allow-Origin: https://lallamagrill.com");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");




if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}



include 'includes/conexion.php';
$conexionObj = new Conexion();
$conexion = $conexionObj->db;

function logPedido($id_pedido, $accion, $detalles = []) {
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    $logFile = $logDir . '/pedidos_dashboard.log';
    $timestamp = date('Y-m-d H:i:s');
    $usuario = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : 'sistema';
    
    $logEntry = [
        'timestamp' => $timestamp,
        'usuario' => $usuario,
        'id_pedido' => $id_pedido,
        'accion' => $accion,
        'detalles' => $detalles
    ];
    
    $logLine = json_encode($logEntry) . ",\n";

    file_put_contents($logFile, $logLine, FILE_APPEND | LOCK_EX);
}

// Ubuscar la impresora por defento
$impresora_predeterminada = "Epson L210 Series";
$impresora_actual = isset($_SESSION['impresora_seleccionada']) ? $_SESSION['impresora_seleccionada'] : $impresora_predeterminada;

// FUNCIONES PARA GENERAAAR EL TICKEEER-----------------
function generarTicketPedido($pedido, $conexion) {
    $sql_platillo = "SELECT name_platillo, precio_platillo FROM platillos WHERE id_platillo = ?";
    $stmt = $conexion->prepare($sql_platillo);
    $stmt->bind_param("i", $pedido['id_platillo']);
    $stmt->execute();
    $platillo = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    



    $total = $pedido['cantidad'] * $platillo['precio_platillo'];
    $hora_pedido = date('d/m/Y H:i:s', strtotime($pedido['fecha_creacion']));
    
    $ticket = "
    <div style=\"font-family: 'Courier New', monospace; font-size: 12px; width: 80mm; padding: 5mm; line-height: 1.2;\">
        <div class='header' style='text-align: center; border-bottom: 1px dashed #000; padding-bottom: 5px; margin-bottom: 5px;'>
            <h2>LA LLAMA GRILL</h2>

            <p>Pedido #{$pedido['id_pedido']}</p>

            <p>$hora_pedido</p>
        </div>
        
        <div class='item' style='margin: 3px 0; display: flex; justify-content: space-between;'><span><strong>Mesa:</strong></span><span>{$pedido['id_mesa']}</span></div>

        <div class='item' style='margin: 3px 0; display: flex; justify-content: space-between;'><span><strong>Cliente:</strong></span><span>{$pedido['nombre_cliente']}</span></div>

        <div class='item' style='margin: 3px 0; display: flex; justify-content: space-between;'><span><strong>Platillo:</strong></span><span>{$platillo['name_platillo']}</span></div>

        <div class='item' style='margin: 3px 0; display: flex; justify-content: space-between;'><span><strong>Cantidad:</strong></span><span>{$pedido['cantidad']}</span></div>



        <div class='item' style='margin: 3px 0; display: flex; justify-content: space-between;'><span><strong>P. Unitario:</strong></span><span>$" . number_format($platillo['precio_platillo'], 2) . "</span></div>
        
        <div class='total' style='font-weight: bold; border-top: 1px dashed #000; padding-top: 5px; margin-top: 5px; text-align: center;'>
            <strong>TOTAL: $" . number_format($total, 2) . "</strong>
        </div>
        
        " . ($pedido['notas_pedido'] ? "<div class='notas' style='margin-top: 8px; font-style: italic;'><strong>Notas:</strong> {$pedido['notas_pedido']}</div>" : "") . "
        
        <div class='footer' style='text-align: center; margin-top: 10px; font-size: 10px;'>
            <p>¡Gracias por su preferencia!</p>
        </div>
    </div>
    ";
    
    return $ticket;
}

//  ENDOPOITN PARA VER NUEVAS ORDENES
if (isset($_GET['check_nuevos'])) {
    if (!isset($_SESSION['ultimo_pedido_id'])) {
        $_SESSION['ultimo_pedido_id'] = 0;
    }
    


    $sql = "SELECT id_pedido, impreso FROM pedidos WHERE id_pedido > ? AND estado_pedido = 'pendiente' ORDER BY id_pedido DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $_SESSION['ultimo_pedido_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $nuevosPedidos = [];
    while($row = $result->fetch_assoc()) {
        $nuevosPedidos[] = $row; 


        
        logPedido($row['id_pedido'], 'nuevo_pedido_detectado_para_dashboard', [
            'ultimo_pedido_id' => $_SESSION['ultimo_pedido_id'],
            'estado_impreso' => $row['impreso'] // Log extra para depurar
        ]);
        
        if ($row['id_pedido'] > $_SESSION['ultimo_pedido_id']) {
            $_SESSION['ultimo_pedido_id'] = $row['id_pedido'];
        }
    }
    $stmt->close();
    
    echo json_encode(['nuevos' => $nuevosPedidos]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['imprimir_ticket'])) {
    $id_pedido = intval($_POST['id_pedido']);



    //OBTENER DATOS DEL PEDIDO 
    
    $sql = "SELECT * FROM pedidos WHERE id_pedido = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_pedido);
    $stmt->execute();
    $pedido = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if ($pedido) {
        echo generarTicketPedido($pedido, $conexion);
    } else {
        echo "Pedido no encontrado";
    }
    exit;
}



//OBTENER LOS DATOS DEL TICKET PARA PYTHON PARA LA APP PARA RESIVIR LAS IMPREISONES

if (isset($_GET['get_ticket_data'])) {


    header('Content-Type: application/json');
    $id_pedido = intval($_GET['id_pedido']);
    



    if ($id_pedido <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID de pedido inválido.']);
        exit;
    }

    // (La consulta para obtener el pedido se mantiene igual)
    $sql = "SELECT p.id_pedido, p.id_mesa, p.nombre_cliente, p.cantidad, p.notas_pedido, p.fecha_creacion,
                   pl.name_platillo, pl.precio_platillo
            FROM pedidos p
            JOIN platillos pl ON p.id_platillo = pl.id_platillo
            WHERE p.id_pedido = ?";
            
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_pedido);
    $stmt->execute();
    $pedido = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if ($pedido) {


        $sqlUpdate = "UPDATE pedidos SET impreso = 1 WHERE id_pedido = ?";

        $stmtUpdate = $conexion->prepare($sqlUpdate);

        $stmtUpdate->bind_param("i", $id_pedido);



        $stmtUpdate->execute();
        $stmtUpdate->close();
        logPedido($id_pedido, 'marcado_como_impreso', ['origen' => 'get_ticket_data_python']);
        
        // PREPARAR DATOS PARA RESPUESTA JSON
        $pedido['total'] = $pedido['cantidad'] * $pedido['precio_platillo'];
        $pedido['fecha_formateada'] = date('d/m/Y H:i:s', strtotime($pedido['fecha_creacion']));

        echo json_encode(['success' => true, 'data' => $pedido]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Pedido no encontrado.']);
    }
    exit; // Detener la ejecución aquí
}




if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pedido'])) {
    $id_pedido = intval($_POST['id_pedido']);

    $sql = "UPDATE pedidos SET estado_pedido = 'entregado' WHERE id_pedido = ?";
    
    if ($stmt = $conexion->prepare($sql)) {
        $stmt->bind_param("i", $id_pedido);
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error en la base de datos.']);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Error preparando la consulta.']);
    }
    exit;
}




$sql = "SELECT nombre_completo, rol_usuario FROM usuarios WHERE id_usuario = ?";
if ($stmt = $conexion->prepare($sql)) {
    $stmt->bind_param("i", $_SESSION['id_usuario']);
    $stmt->execute();
    $stmt->bind_result($nombre_completo, $rol);
    $stmt->fetch();
    $stmt->close()
    
    
    ;
    
    $usuario = [
        'nombre_completo' => $nombre_completo,
        'rol' => $rol
    ];





} else {
    die("Error en la consulta: " . $conexion->error);
}

if (isset($_GET['check_nuevos'])) {
    //VER LE ULTYIMO PEDIDO VISTO
    if (!isset($_SESSION['ultimo_pedido_id'])) {
        $_SESSION['ultimo_pedido_id'] = 0;
    }
    



    $sql = "SELECT id_pedido FROM pedidos WHERE id_pedido > ? AND estado_pedido = 'pendiente' ORDER BY id_pedido DESC";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $_SESSION['ultimo_pedido_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $nuevosPedidos = [];
    while($row = $result->fetch_assoc()) {
        $nuevosPedidos[] = $row;
        // Actualizar el último ID visto
        if ($row['id_pedido'] > $_SESSION['ultimo_pedido_id']) {
            $_SESSION['ultimo_pedido_id'] = $row['id_pedido'];
        }
    }
    $stmt->close();
    
    echo json_encode(['nuevos' => $nuevosPedidos]);
    exit;
}

// --- PAGINACIÓN Y FILTROS PARA PEDIDOS ---
$pedidos_list = [];
$total_pedidos = 0;
$total_pages = 1;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$limit = 10;
$offset = ($page - 1) * $limit;

// Construir consulta base con filtros
$sql_pedidos = "SELECT p.id_pedido, p.id_mesa, p.nombre_cliente, p.estado_pedido, 
                p.id_platillo, p.cantidad, p.fecha_creacion, p.notas_pedido,
                pl.precio_platillo, (p.cantidad * pl.precio_platillo) as total,
                pl.name_platillo
                FROM pedidos p
                LEFT JOIN platillos pl ON p.id_platillo = pl.id_platillo
                WHERE 1=1";
                
$count_sql = "SELECT COUNT(*) as total FROM pedidos p LEFT JOIN platillos pl ON p.id_platillo = pl.id_platillo WHERE 1=1";

$conditions = [];
$params = [];
$types = '';

// Filtro de búsqueda
if (!empty($_GET['search'])) {
    $search_term = "%" . $_GET['search'] . "%";
    $conditions[] = "(p.nombre_cliente LIKE ? OR p.id_mesa LIKE ? OR pl.name_platillo LIKE ?)";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= 'sss';
}

// Filtro por estado
if (!empty($_GET['estado']) && $_GET['estado'] !== 'todos') {
    $conditions[] = "p.estado_pedido = ?";
    $params[] = $_GET['estado'];
    $types .= 's';
}

// Filtro por mesa
if (!empty($_GET['mesa']) && $_GET['mesa'] !== 'todas') {
    $conditions[] = "p.id_mesa = ?";
    $params[] = $_GET['mesa'];
    $types .= 's';
}

// Filtro por rango de fechas
if (!empty($_GET['fecha_desde'])) {
    $conditions[] = "DATE(p.fecha_creacion) >= ?";
    $params[] = $_GET['fecha_desde'];
    $types .= 's';
}

if (!empty($_GET['fecha_hasta'])) {
    $conditions[] = "DATE(p.fecha_creacion) <= ?";
    $params[] = $_GET['fecha_hasta'];
    $types .= 's';
}

// Aplicar condiciones
if (!empty($conditions)) {
    $sql_pedidos .= " AND " . implode(" AND ", $conditions);
    $count_sql .= " AND " . implode(" AND ", $conditions);
}

// Ordenamiento
$sort_option = $_GET['sort'] ?? 'recientes';
switch ($sort_option) {
    case 'antiguos':
        $sql_pedidos .= " ORDER BY p.fecha_creacion ASC";
        break;
    case 'id_asc':
        $sql_pedidos .= " ORDER BY p.id_pedido ASC";
        break;
    case 'id_desc':
        $sql_pedidos .= " ORDER BY p.id_pedido DESC";
        break;
    case 'cliente_asc':
        $sql_pedidos .= " ORDER BY p.nombre_cliente ASC";
        break;
    case 'cliente_desc':
        $sql_pedidos .= " ORDER BY p.nombre_cliente DESC";
        break;
    case 'mesa_asc':
        $sql_pedidos .= " ORDER BY p.id_mesa ASC";
        break;
    case 'mesa_desc':
        $sql_pedidos .= " ORDER BY p.id_mesa DESC";
        break;
    case 'recientes':
    default:
        $sql_pedidos .= " ORDER BY p.fecha_creacion DESC";
        break;
}

// Paginación
$sql_pedidos .= " LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= 'ii';

// Contar total
$stmt_count = $conexion->prepare($count_sql);
if ($stmt_count) {
    if (!empty($params)) {
        // Remover los parámetros de limit/offset para el count
        $count_params = array_slice($params, 0, count($params) - 2);
        $count_types = str_replace('ii', '', $types);
        if (!empty($count_types)) {
            $stmt_count->bind_param($count_types, ...$count_params);
        }
    }
    $stmt_count->execute();
    $count_result = $stmt_count->get_result();
    $total_pedidos = $count_result->fetch_assoc()['total'];
    $total_pages = ceil($total_pedidos / $limit);
    $stmt_count->close();
}

// Obtener pedidos
$stmt_pedidos = $conexion->prepare($sql_pedidos);
if ($stmt_pedidos) {
    if (!empty($params)) {
        $stmt_pedidos->bind_param($types, ...$params);
    }
    $stmt_pedidos->execute();
    $result_pedidos = $stmt_pedidos->get_result();
    
    while ($fila = $result_pedidos->fetch_assoc()) {
        $pedidos_list[] = $fila;
    }
    $stmt_pedidos->close();
}

// Obtener mesas únicas para el filtro
$mesas_list = [];
$sql_mesas = "SELECT DISTINCT id_mesa FROM pedidos ORDER BY id_mesa";
$result_mesas = $conexion->query($sql_mesas);
while ($mesa = $result_mesas->fetch_assoc()) {
    $mesas_list[] = $mesa['id_mesa'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Restaurante</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/admin_style.css">
        <link rel="icon" href="../assets/img/Imagen1.png" type="image/png">

</head>
<body>

    <div class="dashboard-container">
        
        <?php include './includes/header_admins.php'; ?>

        <main class="main-content">
            <header class="main-header">
                <div class="header-left">
                    <button id="menu-toggle" class="menu-toggle-btn">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="welcome-message">
                        <h1>¡Bienvenido, <?php echo htmlspecialchars($usuario['nombre_completo']); ?>!</h1>
                        <p>Gestiona tu restaurante de forma eficiente.</p>
                    </div>
                </div>
                <div class="header-right">
                    <div id="printer-selector-container" style="display: none; align-items: center; gap: 10px;">
                        <label for="printer-select" style="font-weight: 500;">Impresora:</label>
                        <select id="printer-select" style="padding: 8px; border-radius: 5px; background: #2e2318; color: white; border: 1px solid #443729;">
                            <option value="">Cargando impresoras...</option>
                        </select>
                    </div>
                    <div id="clock" class="clock">
                        00:00:00
                    </div>
                </div>
            </header>

            <div class="content-wrapper">
                <section class="dashboard-section" id="pedidos">
                    <h2 class="section-title-dash"><span>Pedidos</span> Activos</h2>
                    
                    <!-- Formulario de Búsqueda y Filtros -->
                    <form method="get" class="search-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="search_keyword">Buscar</label>
                                <input type="text" id="search_keyword" name="search" class="form-control" 
                                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                                    placeholder="Buscar por cliente, mesa o platillo...">
                            </div>
                            
                            <div class="form-group">
                                <label for="filter_estado">Filtrar por Estado</label>
                                <select id="filter_estado" name="estado" class="form-control">
                                    <option value="todos">Todos los estados</option>
                                    <option value="pendiente" <?= ($_GET['estado'] ?? '') == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                    <option value="entregado" <?= ($_GET['estado'] ?? '') == 'entregado' ? 'selected' : '' ?>>Entregado</option>
                                    <option value="cancelado" <?= ($_GET['estado'] ?? '') == 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="filter_mesa">Filtrar por Mesa</label>
                                <select id="filter_mesa" name="mesa" class="form-control">
                                    <option value="todas">Todas las mesas</option>
                                    <?php foreach ($mesas_list as $mesa): ?>
                                        <option value="<?= htmlspecialchars($mesa) ?>" 
                                            <?= ($_GET['mesa'] ?? '') == $mesa ? 'selected' : '' ?>>
                                            Mesa <?= htmlspecialchars($mesa) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            
                            <div class="form-group">
                                <label for="sort_by">Ordenar por</label>
                                <select id="sort_by" name="sort" class="form-control">
                                    <option value="recientes" <?= ($_GET['sort'] ?? '') == 'recientes' ? 'selected' : '' ?>>Más Recientes</option>
                                    <option value="antiguos" <?= ($_GET['sort'] ?? '') == 'antiguos' ? 'selected' : '' ?>>Más Antiguos</option>
                                    <option value="id_asc" <?= ($_GET['sort'] ?? '') == 'id_asc' ? 'selected' : '' ?>>ID (Ascendente)</option>
                                    <option value="id_desc" <?= ($_GET['sort'] ?? '') == 'id_desc' ? 'selected' : '' ?>>ID (Descendente)</option>
                                    <option value="cliente_asc" <?= ($_GET['sort'] ?? '') == 'cliente_asc' ? 'selected' : '' ?>>Cliente (A-Z)</option>
                                    <option value="cliente_desc" <?= ($_GET['sort'] ?? '') == 'cliente_desc' ? 'selected' : '' ?>>Cliente (Z-A)</option>
                                    <option value="mesa_asc" <?= ($_GET['sort'] ?? '') == 'mesa_asc' ? 'selected' : '' ?>>Mesa (Ascendente)</option>
                                    <option value="mesa_desc" <?= ($_GET['sort'] ?? '') == 'mesa_desc' ? 'selected' : '' ?>>Mesa (Descendente)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                            <a href="?" class="btn btn-secondary">Limpiar Filtros</a>
                        </div>
                    </form>

                    <!-- Información de paginación -->
                    <div class="pagination-info">
                        Mostrando <?php echo min($limit, $total_pedidos - $offset); ?> de <?php echo $total_pedidos; ?> pedidos
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID Pedido</th>
                                    <th>Mesa</th>
                                    <th>Cliente</th>
                                    <th>Platillo</th>
                                    <th>Cantidad</th>
                                    <th>Hora Pedido</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($pedidos_list)): ?>
                                    <tr>
                                        <td colspan="9" class="empty-table">
                                            <?= empty($_GET) ? 'No hay pedidos activos en este momento.' : 'No se encontraron resultados.' ?>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($pedidos_list as $row): ?>
                                        <?php
                                        $hora_pedido = date("H:i:s", strtotime($row["fecha_creacion"]));
                                        $total_formateado = number_format($row["total"], 2);
                                        ?>
                                        <tr data-pedido-id="<?= $row['id_pedido'] ?>">
                                            <td><?= $row["id_pedido"] ?></td>
                                            <td><?= $row["id_mesa"] ?></td>
                                            <td><?= htmlspecialchars($row["nombre_cliente"]) ?></td>
                                            <td><?= htmlspecialchars($row["name_platillo"]) ?></td>
                                            <td><?= $row["cantidad"] ?></td>
                                            <td><?= $hora_pedido ?></td>
                                            <td>$<?= $total_formateado ?></td>
                                            <td>
                                                <span class="estado-badge estado-<?= $row["estado_pedido"] ?>">
                                                    <?= ucfirst($row["estado_pedido"]) ?>
                                                </span>
                                            </td>
                                            <td class="acciones">
                                                <?php if ($row["estado_pedido"] != 'entregado'): ?>
                                                    <button class='btn btn-entregar' onclick='marcarEntregado(<?= $row["id_pedido"] ?>)'>
                                                        <i class="fas fa-check-circle"></i> 
                                                    </button>
                                                <?php endif; ?>

                                                <button class='btn btn-info' onclick='mostrarDetallesPedido(<?= json_encode($row) ?>)'>
                                                    <i class="fas fa-info-circle"></i> 
                                                </button>

                                                <button class='btn btn-print' onclick='abrirVentanaImpresion(<?= $row["id_pedido"] ?>)'>
                                                    <i class="fas fa-print"></i>
                                                </button>
                                            </td>

                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Paginación -->
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?<?= http_build_query(array_merge($_GET, ['page' => 1])) ?>">« Primero</a>
                                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">‹ Anterior</a>
                            <?php endif; ?>

                            <?php
                            $range = 2;
                            $start = max(1, $page - $range);
                            $end = min($total_pages, $page + $range);

                            if ($start > 1) echo '<span>...</span>';
                            
                            for ($i = $start; $i <= $end; $i++): ?>
                                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" 
                                class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                            <?php endfor;
                            
                            if ($end < $total_pages) echo '<span>...</span>';
                            ?>

                            <?php if ($page < $total_pages): ?>
                                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">Siguiente ›</a>
                                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $total_pages])) ?>">Último »</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        </main>
    </div>

    <!-- Modal para mostrar detalles del pedido -->
    <div id="modalDetalles" class="modal-backdrop">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detalles del Pedido</h2>
                <button class="modal-close" onclick="cerrarDetalles()">&times;</button>
            </div>
            <div id="detallesContenido">
                <!-- Aquí se cargarán los detalles del pedido -->
            </div>
            <div class="modal-footer">
                <button class="btn-close-modal" onclick="cerrarDetalles()">Cerrar</button>
            </div>
        </div>
    </div>






    <script>
        let ultimoPedidoId = 0;
        let ordenesImpresas = new Set();




function inicializarDetectorPedidos() {
    //INIICAR LE DETECOTR D ELOS PEDIDOS PARA MANDAR A IMPRIMIR 
    const filas = document.querySelectorAll('tr[data-pedido-id]');
    if (filas.length > 0) {
        ultimoPedidoId = Math.max(...Array.from(filas).map(tr => 
            parseInt(tr.getAttribute('data-pedido-id'))
        ));
        

        filas.forEach(tr => {
            const idPedido = parseInt(tr.getAttribute('data-pedido-id'));
            ordenesImpresas.add(idPedido);
        });
    }
        setInterval(verificarNuevosPedidos, 5000);
}




function verificarNuevosPedidos() {
    fetch('dashboard.php?check_nuevos=1')
        .then(response => response.json())
        .then(data => {
            if (data.nuevos && data.nuevos.length > 0) {

                let seDebeRecargarLaTabla = false; 
                

                data.nuevos.forEach(pedido => {





                    if (pedido.id_pedido > ultimoPedidoId) {
                        
                        ultimoPedidoId = pedido.id_pedido; 
                        seDebeRecargarLaTabla = true; 



                        console.log(`Nuevo pedido detectado: #${pedido.id_pedido}, Estado impreso: ${pedido.impreso}`);
                        mostrarNotificacionPedido(pedido.id_pedido);


                        // Solo mandamos a imprimir si el 
                        //  'impreso' es 0.
                       
                        if (pedido.impreso == 0) {
                            console.log(`✅ Enviando pedido #${pedido.id_pedido} a imprimir desde el dashboard (respaldo).`);
                            abrirVentanaImpresion(pedido.id_pedido);
                        } else {
                            console.log(`ℹ️ Pedido #${pedido.id_pedido} ya fue impreso por otro sistema (Python). No se duplicará la impresión.`);
                        }


                    }

                });


                // 3. Si se detectó al menos un pedido nuevo, recargamos la tabla una sola vez.
                if (seDebeRecargarLaTabla) {
                    recargarTablaPedidos();
                }
                
            }

        })

        .catch(error => console.error('Error verificando pedidos:', error));
}


//MOSTRAR LA NOTIFICAION DEL PEDIDO
        function mostrarNotificacionPedido(idPedido) {



            const notificacion = document.createElement('div');
    notificacion.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #4CAF50;
        color: white;
        padding: 15px 20px;
        border-radius: 5px;
        z-index: 10000;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        animation: fadeIn 0.5s;
    `;
    notificacion.innerHTML = `
        <strong>¡Nuevo Pedido Detectado!</strong><br>
        Pedido #${idPedido}
    `;
    
    document.body.appendChild(notificacion);
    
    //EL SET TIMEOUT
    setTimeout(() => {
        notificacion.style.animation = 'fadeOut 0.5s';
        setTimeout(() => {
            if (notificacion.parentNode) {
                notificacion.parentNode.removeChild(notificacion);
            }
        }, 500);
    }, 5000);
}



        function recargarTablaPedidos() {

            console.log('Iniciando recarga de tabla...');
            
            const urlParaRecargar = window.location.pathname + '?cache_bust=' + new Date().getTime();

            fetch(urlParaRecargar)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('La respuesta de red no fue exitosa: ' + response.statusText);
                    }
                    return response.text();
                })
                .then(html => {

                    //LOG PARAV ER SI SI SIRVE
                    console.log('✅ HTML recibido del servidor.');
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    


                    const nuevoContenido = doc.querySelector('.dashboard-section#pedidos');
                    const seccionActual = document.querySelector('.dashboard-section#pedidos');
                    
                    if (nuevoContenido && seccionActual) {
                        console.log('🔍 Contenido nuevo y sección actual encontrados. Reemplazando...');
                        seccionActual.innerHTML = nuevoContenido.innerHTML;
                        console.log('✅ ¡Tabla actualizada en el DOM!');
                        


                    } else {


                        console.error('❌ Error: No se pudo encontrar ".dashboard-section#pedidos" en el HTML recibido o en la página actual.');
                        console.log('Contenido nuevo:', nuevoContenido);
                        console.log('Sección actual:', seccionActual);
                    }
                })
                .catch(error => console.error('🚨 Error fatal durante la recarga de la tabla:', error));
        }



function mostrarNotificacionSimple(mensaje, tipo = 'success') {
    const notificacion = document.createElement('div');
    notificacion.textContent = mensaje;
    notificacion.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px;
        border-radius: 8px;
        color: white;
        background-color: ${tipo === 'success' ? '#28a745' : '#dc3545'};
        z-index: 1001;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        transition: opacity 0.5s;
    `;
    document.body.appendChild(notificacion);

    setTimeout(() => {
        notificacion.style.opacity = '0';
        setTimeout(() => notificacion.remove(), 500);
    }, 4000);
}



//FUCNIONA PARA ABRIR VENTAN (YA NO SE USA)
async function abrirVentanaImpresion(idPedido) {
    if (window.electronAPI) {
        const selectorImpresora = document.getElementById('printer-select');
        const impresoraSeleccionada = selectorImpresora ? selectorImpresora.value : null;

        if (!impresoraSeleccionada) {
            alert('Por favor, selecciona una impresora antes de imprimir.');
            return;
        }

        try {
            // 1. Pide el HTML del ticket a tu servidor
            const response = await fetch('https://lallamagrill.com/dashboard.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `imprimir_ticket=1&id_pedido=${idPedido}`
            });
            
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

            // PHP devuelve HTML, así que usamos .text()
            const ticketHtml = await response.text();

            // 2. Envía el HTML y el nombre de la impresora a Electron (CON ID PEDIDO)
            const printResult = await window.electronAPI.printTicket({
                ticketHtml: ticketHtml,
                printerName: impresoraSeleccionada,
                idPedido: idPedido  // ← Añade esta línea
            });

            if (printResult.success) {
                console.log(`✅ Ticket #${idPedido} enviado correctamente a "${impresoraSeleccionada}".`);
                
                // Log successful print request from browser
                await fetch('dashboard.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `log_pedido=1&id_pedido=${idPedido}&accion=impresion_solicitada&impresora=${encodeURIComponent(impresoraSeleccionada)}`
                });
            } else {
                console.error(`❌ Error de impresión en Electron: ${printResult.error}`);
                
                // Log print error
                await fetch('dashboard.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `log_pedido=1&id_pedido=${idPedido}&accion=error_impresion&error=${encodeURIComponent(printResult.error)}`
                });
                
                alert(`Error al imprimir desde Electron: ${printResult.error}`);
            }
        } catch (error) {
            console.error('Error de conexión o al generar el ticket:', error);
            
            // Log connection error
            await fetch('dashboard.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `log_pedido=1&id_pedido=${idPedido}&accion=error_conexion&error=${encodeURIComponent(error.message)}`
            });
            
            alert('Error de conexión. No se pudo obtener el ticket para imprimir.');
        }
    } else {
                // 3. Fallback para navegador web (si no se ejecuta en Electron)
                console.warn('API de Electron no detectada. Usando método de impresión del navegador.');
                const printWindow = window.open('', `print_${idPedido}`, 'width=350,height=600');
                // Aquí necesitamos obtener el HTML antes de abrir la ventana
                fetch('dashboard.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `imprimir_ticket=1&id_pedido=${idPedido}`
                }).then(res => res.text()).then(html => {
                    printWindow.document.write(html);
                    printWindow.document.close();
                    printWindow.print();
                });
            }
}


async function cargarImpresoras() {
            const selector = document.getElementById('printer-select');
            if (!selector) return;

            try {
                const impresoras = await window.electronAPI.getPrinters();
                selector.innerHTML = ''; 

                if (impresoras.length === 0) {
                    selector.innerHTML = '<option value="">No hay impresoras</option>';
                    return;
                }

                impresoras.forEach(imp => {
                    const opcion = document.createElement('option');
                    opcion.value = imp.name;
                    opcion.textContent = imp.displayName || imp.name; 
                    if (imp.isDefault) {
                        opcion.textContent += ' (Predeterminada)';
                    }
                    selector.appendChild(opcion);
                });

                const impresoraGuardada = localStorage.getItem('impresoraSeleccionada');
                if (impresoraGuardada && selector.querySelector(`option[value="${impresoraGuardada}"]`)) {
                    selector.value = impresoraGuardada;
                }



                selector.addEventListener('change', () => {
                    localStorage.setItem('impresoraSeleccionada', selector.value);
                });

            } catch (error) {
                console.error('Error al cargar impresoras:', error);
                selector.innerHTML = '<option value="">Error al cargar</option>';
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            if (window.electronAPI) {
                console.log('✅ Entorno de Electron detectado. Habilitando funciones de escritorio.');
                document.getElementById('printer-selector-container').style.display = 'flex';
                cargarImpresoras();
            }else{
                console.log('error')
            }
            
            inicializarDetectorPedidos();
            
            // Lógica del reloj
            const clockElement = document.getElementById('clock');
            
            function updateClock() {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                clockElement.textContent = `${hours}:${minutes}:${seconds}`;
            }

            updateClock();
            setInterval(updateClock, 1000);
        });

        function marcarEntregado(idPedido) {
            if (!confirm('¿Estás seguro de marcar este pedido como ENTREGADO?')) {
                return;
            }

            fetch('dashboard.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id_pedido=' + idPedido
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const filaPedido = document.querySelector(`tr[data-pedido-id="${idPedido}"]`);
                    filaPedido.querySelector('.estado-badge').textContent = 'Entregado';
                    filaPedido.querySelector('.estado-badge').className = 'estado-badge estado-entregado';
                    filaPedido.querySelector('.btn-entregar').remove();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Hubo un error al actualizar el estado.');
            });
        }

        function mostrarDetallesPedido(pedido) {
            const modal = document.getElementById('modalDetalles');
            const contenido = document.getElementById('detallesContenido');
            
            const html = `
                <div class="detalles-grid">
                    <div class="detalle-item">
                        <strong>ID Pedido:</strong>
                        <div>${pedido.id_pedido}</div>
                    </div>
                    <div class="detalle-item">
                        <strong>Mesa:</strong>
                        <div>${pedido.id_mesa}</div>
                    </div>
                    <div class="detalle-item">
                        <strong>Cliente:</strong>
                        <div>${pedido.nombre_cliente}</div>
                    </div>
                    <div class="detalle-item">
                        <strong>Num. Platillo:</strong>
                        <div>${pedido.id_platillo}</div>
                    </div>
                    <div class="detalle-item">
                        <strong>Nombre Platillo:</strong>
                        <div>${pedido.name_platillo || 'N/A'}</div>
                    </div>
                    <div class="detalle-item">
                        <strong>Cantidad:</strong>
                        <div>${pedido.cantidad}</div>
                    </div>
                    <div class="detalle-item">
                        <strong>Precio Unitario:</strong>
                        <div>$${parseFloat(pedido.precio_platillo).toFixed(2)}</div>
                    </div>
                    <div class="detalle-item">
                        <strong>Total:</strong>
                        <div>$${parseFloat(pedido.total).toFixed(2)}</div>
                    </div>
                    <div class="detalle-item full-width">
                        <strong>Hora del Pedido:</strong>
                        <div>${new Date(pedido.fecha_creacion).toLocaleString()}</div>
                    </div>
                    <div class="detalle-item">
                        <strong>Estado:</strong>
                        <div class="estado-badge estado-${pedido.estado_pedido.toLowerCase()}">${pedido.estado_pedido}</div>
                    </div>
                    <div class="detalle-item full-width">
                        <strong>Notas:</strong>
                        <div>${pedido.notas_pedido || 'Sin notas'}</div>
                    </div>
                </div>
            `;
            
            contenido.innerHTML = html;
            modal.style.display = 'block';
        }

        function cerrarDetalles() {
            document.getElementById('modalDetalles').style.display = 'none';
        }

        // Cerrar modal al hacer clic fuera del contenido
        document.getElementById('modalDetalles').addEventListener('click', function(e) {
            if (e.target.id === 'modalDetalles') {
                cerrarDetalles();
            }
        });
    </script>
</body>
</html>