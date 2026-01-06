<?php
//--------------- CODIGO PARA GENERAR LAS MESAS CON QR ETC... --------------//




if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


//VERIFICAR SI SE LOGUEA
if (!isset($_SESSION['id_usuario'])) {

    header('Location: login.php');
    exit; 
}

require_once 'includes/conexion.php';
$mensaje_exito = '';
$mensaje_error = '';



require_once 'includes/phpqrcode/qrlib.php';

function generarQRConNumero($url, $numero_mesa, $ruta_destino) {
   


    $temp_qr = 'uploads/qr_codes/temp_' . time() . '.png';
    QRcode::png($url, $temp_qr, 'H', 8, 2);
    
    // Cargar la imagen QR
    $qr_image = imagecreatefrompng($temp_qr);
    $width = imagesx($qr_image);
    $height = imagesy($qr_image);
    
    // Crear una nueva imagen con fondo blanco
    $final_image = imagecreatetruecolor($width, $height);
    $blanco = imagecolorallocate($final_image, 255, 255, 255);
    imagefill($final_image, 0, 0, $blanco);
    
    // Copiar el QR en la nueva imagen
    imagecopy($final_image, $qr_image, 0, 0, 0, 0, $width, $height);
    
    // Colores
    $naranja = imagecolorallocate($final_image, 236, 82, 33); // #EC5221
    $negro = imagecolorallocate($final_image, 0, 0, 0);
    
    // Coordenadas del centro
    $centro_x = $width / 2;
    $centro_y = $height / 2;
    
    // Dibujar círculo naranja
    $radio_circulo = min($width, $height) * 0.09; // Aumentado para mejor visibilidad
    imagefilledellipse($final_image, $centro_x, $centro_y, $radio_circulo * 2, $radio_circulo * 2, $naranja);
    
    // Configurar texto
    $texto = $numero_mesa;
    // Ajustar el tamaño de la fuente dinámicamente
    $tamanio_fuente = $radio_circulo * 0.15;
    
    // Usar fuente TrueType si está disponible
    $fuente_path = 'includes/fuentes/arial.ttf';
    
    if (file_exists($fuente_path) && function_exists('imagettftext')) {
        // Calcular dimensiones del texto
        $bbox = imagettfbbox($tamanio_fuente, 0, $fuente_path, $texto);
        $texto_width = $bbox[2] - $bbox[0];
        $texto_height = $bbox[1] - $bbox[7];
        
        // Posicionar texto en el centro
        $texto_x = $centro_x - ($texto_width / 2);
        $texto_y = $centro_y + ($texto_height / 2);
        
        imagettftext($final_image, $tamanio_fuente, 0, $texto_x, $texto_y, $blanco, $fuente_path, $texto);
    } else {
        // Fallback a fuente GD
        $fuente = 5;
        $texto_width = imagefontwidth($fuente) * strlen($texto);
        $texto_height = imagefontheight($fuente);
        $texto_x = $centro_x - ($texto_width / 2);
        $texto_y = $centro_y - ($texto_height / 2);
        imagestring($final_image, $fuente, $texto_x, $texto_y, $texto, $blanco);
    }
    
    // Guardar imagen final
    imagepng($final_image, $ruta_destino);
    
    // Liberar memoria
    imagedestroy($qr_image);
    imagedestroy($final_image);
    
    // Eliminar archivo temporal
    if (file_exists($temp_qr)) {
        unlink($temp_qr);
    }
    
    return file_exists($ruta_destino);
}


// --- LÓGICA DE PROCESAMIENTO DE FORMULARIOS POST CREAR ELIMINAR EDITAR ETC.. ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {

    // --- ACCIÓN: CREAR NUEVA MESA ---
    if ($_POST['action'] === 'crear_mesa') {
        $numero_mesa = trim($_POST['numero_mesa'] ?? '');
        $identificador = trim($_POST['identificador'] ?? '');
        $nav_link = trim($_POST['nav_link'] ?? '');
        $visible = isset($_POST['visible']) ? 1 : 0;

        if (empty($numero_mesa)) {
            $mensaje_error = "El número de mesa es obligatorio.";
        } else {



            $sql_verificar = "SELECT id_mesa FROM mesas WHERE numero_mesa = ?";
            $stmt_verificar = $conexion->prepare($sql_verificar);
            $stmt_verificar->bind_param("s", $numero_mesa);
            $stmt_verificar->execute();
            $stmt_verificar->store_result();
            
            if ($stmt_verificar->num_rows > 0) {
                $mensaje_error = "Ya existe una mesa con el número $numero_mesa. Por favor, usa un número diferente.";
                $stmt_verificar->close();
            } else {
                $stmt_verificar->close();
                
                // Generar la URL para el QR
                $url_qr = "https://lallamagrill.com/mesa_front.php?mesa=" . urlencode($numero_mesa);
                
                $ruta_foto_mesa = null;


                //PORCESAR LA IMAGEN 
                if (isset($_FILES['foto_mesa']) && $_FILES['foto_mesa']['error'] == 0) {
                    $directorio_subida = 'uploads/mesas/';
                    if (!is_dir($directorio_subida)) {
                        mkdir($directorio_subida, 0777, true);
                    }
                    $nombre_archivo = time() . '_' . basename($_FILES['foto_mesa']['name']);
                    $ruta_destino = $directorio_subida . $nombre_archivo;

                    if (move_uploaded_file($_FILES['foto_mesa']['tmp_name'], $ruta_destino)) {
                        $ruta_foto_mesa = $ruta_destino;
                    } else {
                        $mensaje_error = "Hubo un error al subir la imagen de la mesa.";
                    }
                }

                // Generar y guardar el código QR con número
                $directorio_qr = 'uploads/qr_codes/';
                if (!is_dir($directorio_qr)) {
                    mkdir($directorio_qr, 0777, true);
                }
                $nombre_archivo_qr = 'mesa_' . $numero_mesa . '_' . time() . '.png';
                $ruta_qr = $directorio_qr . $nombre_archivo_qr;
                
                // Generar el código QR con número en el centro
                if (generarQRConNumero($url_qr, $numero_mesa, $ruta_qr)) {
                    // QR generado exitosamente
                } else {
                    $mensaje_error = "Error al generar el código QR con el número.";
                }

                if (empty($mensaje_error)) {
                    $sql = "INSERT INTO mesas (numero_mesa, identificador, codigo_qr, foto_mesa, nav_link, visible) VALUES (?, ?, ?, ?, ?, ?)";
                    $stmt = $conexion->prepare($sql);
                    if ($stmt) {
                        $stmt->bind_param("sssssi", $numero_mesa, $identificador, $ruta_qr, $ruta_foto_mesa, $nav_link, $visible);
                        if ($stmt->execute()) {
                            $mensaje_exito = "Mesa creada exitosamente con código QR.";
                        } else {
                            $mensaje_error = "Error al crear la mesa: " . $stmt->error;
                        }
                        $stmt->close();
                    } else {
                        $mensaje_error = "Error al preparar la consulta: " . $conexion->error;
                    }
                }
            }
        }
    }



    // --- ACCIÓN: ACTUALIZAR MESA ---
    if ($_POST['action'] === 'actualizar_mesa') {
        $id_mesa = $_POST['id_mesa'] ?? null;
        $numero_mesa = trim($_POST['numero_mesa'] ?? '');
        $identificador = trim($_POST['identificador'] ?? '');
        $nav_link = trim($_POST['nav_link'] ?? '');
        $visible = isset($_POST['visible']) ? 1 : 0;

        if (empty($numero_mesa) || empty($id_mesa)) {
            $mensaje_error = "El número de mesa y ID son obligatorios.";
        } else {



            $sql_verificar = "SELECT id_mesa FROM mesas WHERE numero_mesa = ? AND id_mesa != ?";
            $stmt_verificar = $conexion->prepare($sql_verificar);
            $stmt_verificar->bind_param("si", $numero_mesa, $id_mesa);
            $stmt_verificar->execute();
            $stmt_verificar->store_result();
            
            if ($stmt_verificar->num_rows > 0) {
                $mensaje_error = "Ya existe otra mesa con el número $numero_mesa. Por favor, usa un número diferente.";
                $stmt_verificar->close();
            } else {



                $stmt_verificar->close();
                
                $ruta_foto_mesa = $_POST['foto_mesa_actual'] ?? null;
                if (isset($_FILES['foto_mesa']) && $_FILES['foto_mesa']['error'] == 0) {
                    $directorio_subida = 'uploads/mesas/';
                    if (!is_dir($directorio_subida)) {
                        mkdir($directorio_subida, 0777, true);
                    }
                    $nombre_archivo = time() . '_' . basename($_FILES['foto_mesa']['name']);
                    $ruta_destino = $directorio_subida . $nombre_archivo;

                    if (move_uploaded_file($_FILES['foto_mesa']['tmp_name'], $ruta_destino)) {
                        // Eliminar foto anterior si existe
                        if (!empty($ruta_foto_mesa) && file_exists($ruta_foto_mesa)) {
                            unlink($ruta_foto_mesa);
                        }
                        $ruta_foto_mesa = $ruta_destino;
                    } else {
                        $mensaje_error = "Hubo un error al subir la nueva imagen de la mesa.";
                    }
                }

                // Si el número de mesa cambió, regenerar el QR
                $sql_mesa_actual = "SELECT numero_mesa, codigo_qr FROM mesas WHERE id_mesa = ?";
                $stmt_mesa_actual = $conexion->prepare($sql_mesa_actual);
                $stmt_mesa_actual->bind_param("i", $id_mesa);
                $stmt_mesa_actual->execute();
                $resultado_mesa_actual = $stmt_mesa_actual->get_result();
                $mesa_actual = $resultado_mesa_actual->fetch_assoc();
                $stmt_mesa_actual->close();

                $ruta_qr_actual = $mesa_actual['codigo_qr'];
                $numero_mesa_anterior = $mesa_actual['numero_mesa'];

                // Si cambió el número de mesa, generar nuevo QR
                if ($numero_mesa_anterior != $numero_mesa) {
                    // Eliminar QR anterior
                    if (!empty($ruta_qr_actual) && file_exists($ruta_qr_actual)) {
                        unlink($ruta_qr_actual);
                    }

                    $url_qr = "https://lallamagrill.com/mesa_front.php?mesa=" . urlencode($numero_mesa);
                    
                    // Generar nuevo código QR con número
                    $directorio_qr = 'uploads/qr_codes/';
                    $nombre_archivo_qr = 'mesa_' . $numero_mesa . '_' . time() . '.png';
                    $ruta_qr_nueva = $directorio_qr . $nombre_archivo_qr;
                    
                    if (generarQRConNumero($url_qr, $numero_mesa, $ruta_qr_nueva)) {
                        $ruta_qr_actual = $ruta_qr_nueva;
                    } else {
                        $mensaje_error = "Error al generar el nuevo código QR.";
                    }
                }

                if (empty($mensaje_error)) {
                    $sql = "UPDATE mesas SET numero_mesa = ?, identificador = ?, codigo_qr = ?, foto_mesa = ?, nav_link = ?, visible = ? WHERE id_mesa = ?";
                    $stmt = $conexion->prepare($sql);
                    if ($stmt) {
                        $stmt->bind_param("sssssii", $numero_mesa, $identificador, $ruta_qr_actual, $ruta_foto_mesa, $nav_link, $visible, $id_mesa);
                        if ($stmt->execute()) {
                            $mensaje_exito = "Mesa actualizada exitosamente.";
                        } else {
                            $mensaje_error = "Error al actualizar la mesa: " . $stmt->error;
                        }
                        $stmt->close();
                    } else {
                        $mensaje_error = "Error al preparar la consulta: " . $conexion->error;
                    }
                }
            }
        }
    }

    // --- ACCIÓN: ELIMINAR MESA ---
    if ($_POST['action'] === 'eliminar_mesa') {
        $id_mesa = $_POST['id_mesa'] ?? null;
        
        if (empty($id_mesa)) {
            $mensaje_error = "ID de mesa no especificado.";
        } else {
            // Obtener información de la mesa para eliminar archivos
            $sql_select = "SELECT codigo_qr, foto_mesa FROM mesas WHERE id_mesa = ?";
            $stmt_select = $conexion->prepare($sql_select);
            $stmt_select->bind_param("i", $id_mesa);
            $stmt_select->execute();
            $resultado = $stmt_select->get_result();
            $mesa = $resultado->fetch_assoc();
            $stmt_select->close();
            
            // Eliminar archivos físicos
            if (!empty($mesa['codigo_qr']) && file_exists($mesa['codigo_qr'])) {
                unlink($mesa['codigo_qr']);
            }
            if (!empty($mesa['foto_mesa']) && file_exists($mesa['foto_mesa'])) {
                unlink($mesa['foto_mesa']);
            }
            
            // Eliminar registro de la base de datos
            $sql = "DELETE FROM mesas WHERE id_mesa = ?";
            $stmt = $conexion->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("i", $id_mesa);
                if ($stmt->execute()) {
                    $mensaje_exito = "Mesa eliminada exitosamente.";
                } else {
                    $mensaje_error = "Error al eliminar la mesa: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $mensaje_error = "Error al preparar la consulta: " . $conexion->error;
            }
        }
    }
}


// --- LÓGICA DE VISUALIZACIÓN (GET) ---
$tab = $_GET['tab'] ?? 'crear_mesas';

// Preparar datos para la lista de mesas
$mesas_list = [];
$total_mesas = 0;
$total_pages = 1;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$limit = 5; // Resultados por página
$offset = ($page - 1) * $limit;

if ($tab === 'listado_mesas') {
    // Construir consulta base con filtros
    $sql_mesas = "SELECT id_mesa, numero_mesa, identificador, foto_mesa, codigo_qr, visible, fecha_creacion FROM mesas WHERE 1=1";
    $count_sql = "SELECT COUNT(*) as total FROM mesas WHERE 1=1";
    
    $conditions = [];
    $params = [];
    $types = '';
    
    // Filtro de búsqueda
    if (!empty($_GET['search'])) {
        $search_term = "%" . $_GET['search'] . "%";
        $conditions[] = "(numero_mesa LIKE ? OR identificador LIKE ?)";
        $params[] = $search_term;
        $params[] = $search_term;
        $types .= 'ss';
    }
    
    // Filtro por visibilidad
    if (isset($_GET['visible']) && $_GET['visible'] !== 'todos') {
        $conditions[] = "visible = ?";
        $params[] = $_GET['visible'];
        $types .= 'i';
    }
    
    // Aplicar condiciones a las consultas
    if (!empty($conditions)) {
        $sql_mesas .= " AND " . implode(" AND ", $conditions);
        $count_sql .= " AND " . implode(" AND ", $conditions);
    }
    
    // Ordenamiento
    $sort_option = $_GET['sort'] ?? 'recientes';
    switch ($sort_option) {
        case 'numero_asc':
            $sql_mesas .= " ORDER BY numero_mesa ASC";
            break;
        case 'numero_desc':
            $sql_mesas .= " ORDER BY numero_mesa DESC";
            break;
        case 'recientes':
        default:
            $sql_mesas .= " ORDER BY fecha_creacion DESC";
            break;
    }
    
    // Contar total de resultados
    $stmt_count = $conexion->prepare($count_sql);
    if ($stmt_count) {
        if (!empty($types)) {
            $stmt_count->bind_param($types, ...$params);
        }
        $stmt_count->execute();
        $count_result = $stmt_count->get_result();
        $total_mesas = $count_result->fetch_assoc()['total'];
        $total_pages = ceil($total_mesas / $limit);
        $stmt_count->close();
    }

    // Añadir paginación a la consulta principal
    $sql_mesas .= " LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    $types .= 'ii';
    
    // Obtener mesas para la página actual
    $stmt_mesas = $conexion->prepare($sql_mesas);
    if ($stmt_mesas) {
        if (!empty($types)) {
            $stmt_mesas->bind_param($types, ...$params);
        }
        $stmt_mesas->execute();
        $resultado_mesas = $stmt_mesas->get_result();
        
        while ($fila = $resultado_mesas->fetch_assoc()) {
            $mesas_list[] = $fila;
        }
        $stmt_mesas->close();
    }
}


// Obtener datos de mesa específica para edición
$mesa_editar = null;
if (isset($_GET['editar'])) {
    $tab = 'crear_mesas'; // Forzar la visualización de la pestaña de creación/edición
    $id_editar = (int)$_GET['editar'];
    $sql_editar = "SELECT * FROM mesas WHERE id_mesa = ?";
    $stmt_editar = $conexion->prepare($sql_editar);
    $stmt_editar->bind_param("i", $id_editar);
    $stmt_editar->execute();
    $resultado_editar = $stmt_editar->get_result();
    $mesa_editar = $resultado_editar->fetch_assoc();
    $stmt_editar->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Mesas</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <link rel="stylesheet" href="./assets/css/admin_style.css">
        <link rel="icon" href="../assets/img/Imagen1.png" type="image/png">

</head>
<body>

<div class="dashboard-container">
    <?php include 'includes/header_admins.php'; ?>

    <main class="main-content">
        <h1>Gestión de Mesas</h1>

        <?php if ($mensaje_exito): ?>
            <div class="alert alert-success"><?= htmlspecialchars($mensaje_exito) ?></div>
        <?php endif; ?>
        <?php if ($mensaje_error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($mensaje_error) ?></div>
        <?php endif; ?>

        <div class="tabs">
            <a class="tab <?= $tab === 'crear_mesas' ? 'active' : '' ?>" href="?tab=crear_mesas">Crear/Editar Mesas</a>
            <a class="tab <?= $tab === 'listado_mesas' ? 'active' : '' ?>" href="?tab=listado_mesas">Listado de Mesas</a>
        </div>

        <div class="tab-content">

            <?php if ($tab === 'crear_mesas'): ?>
            <div id="crear_mesas">
                <section class="dashboard-section">
                    <h2><?= $mesa_editar ? 'Editar Mesa' : 'Añadir Nueva Mesa' ?></h2>
                    <form action="?tab=listado_mesas" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="<?= $mesa_editar ? 'actualizar_mesa' : 'crear_mesa' ?>">
                        <?php if ($mesa_editar): ?>
                            <input type="hidden" name="id_mesa" value="<?= $mesa_editar['id_mesa'] ?>">
                            <input type="hidden" name="foto_mesa_actual" value="<?= htmlspecialchars($mesa_editar['foto_mesa'] ?? '') ?>">
                        <?php endif; ?>
                        
                        <div class="form-group">
                            <label for="numero_mesa">Número de Mesa *</label>
                            <input type="text" id="numero_mesa" name="numero_mesa" class="form-control" 
                                value="<?= htmlspecialchars($mesa_editar['numero_mesa'] ?? '') ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="identificador">Identificador</label>
                            <input type="text" id="identificador" name="identificador" class="form-control" 
                                value="<?= htmlspecialchars($mesa_editar['identificador'] ?? '') ?>" 
                                placeholder="Ej: Mesa familiar, Mesa terraza...">
                        </div>

                        <div class="form-group">
                            <label for="foto_mesa">Imagen de la Mesa (Opcional)</label>
                            <input type="file" id="foto_mesa" name="foto_mesa" class="form-control" accept="image/*">
                            <?php if ($mesa_editar && !empty($mesa_editar['foto_mesa'])): ?>
                                <div class="current-image">
                                    <p>Imagen actual:</p>
                                    <img src="<?= htmlspecialchars($mesa_editar['foto_mesa']) ?>" alt="Imagen actual" class="thumb-64" style="max-width: 100px;">
                                </div>
                            <?php endif; ?>
                        </div>

                        
                        <button type="submit" class="btn" style="margin-top: 1rem;">
                            <?= $mesa_editar ? 'Actualizar Mesa' : 'Crear mesa' ?>
                        </button>
                        
                        <?php if ($mesa_editar): ?>
                            <a href="?tab=listado_mesas" class="btn btn-secondary">Cancelar</a>
                        <?php endif; ?>
                    </form>
                </section>
            </div>
            <?php endif; ?>

            <?php if ($tab === 'listado_mesas'): ?>
            <div id="listado_mesas">
                <section class="dashboard-section">
                    <h2>Listado de Mesas</h2>
                    
                     <form method="get" class="search-form">
                        <input type="hidden" name="tab" value="listado_mesas">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="search_keyword">Buscar</label>
                                <input type="text" id="search_keyword" name="search" class="form-control" 
                                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                                    placeholder="Buscar por número o identificador...">
                            </div>
                            
                            <div class="form-group">
                                <label for="sort_by">Ordenar por</label>
                                <select id="sort_by" name="sort" class="form-control">
                                    <option value="recientes" <?= ($_GET['sort'] ?? '') == 'recientes' ? 'selected' : '' ?>>Más Recientes</option>
                                    <option value="numero_asc" <?= ($_GET['sort'] ?? '') == 'numero_asc' ? 'selected' : '' ?>>Número (Asc)</option>
                                    <option value="numero_desc" <?= ($_GET['sort'] ?? '') == 'numero_desc' ? 'selected' : '' ?>>Número (Desc)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                            <a href="?tab=listado_mesas" class="btn btn-secondary">Limpiar Filtros</a>
                        </div>
                    </form>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Número</th>
                                    <th>Identificador</th>
                                    <th>Imagen</th>
                                    <th>Código QR</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($mesas_list)): ?>
                                    <tr>
                                        <td colspan="7" class="empty-table">
                                            No se encontraron resultados para los filtros aplicados.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($mesas_list as $mesa): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($mesa['numero_mesa']) ?></td>
                                        <td><?= htmlspecialchars($mesa['identificador'] ?? 'N/A') ?></td>
                                        <td>
                                            <?php if (!empty($mesa['foto_mesa']) && file_exists($mesa['foto_mesa'])): ?>
                                                <img src="<?= htmlspecialchars($mesa['foto_mesa']) ?>" alt="Mesa <?= htmlspecialchars($mesa['numero_mesa']) ?>" class="thumb-64">
                                            <?php else: ?>
                                                <div class="no-image">Sin Foto</div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($mesa['codigo_qr']) && file_exists($mesa['codigo_qr'])): ?>
                                                <img src="<?= htmlspecialchars($mesa['codigo_qr']) ?>" alt="QR Mesa <?= htmlspecialchars($mesa['numero_mesa']) ?>" class="thumb-64">
                                                <br>
                                                <a href="<?= htmlspecialchars($mesa['codigo_qr']) ?>" download="qr_mesa_<?= htmlspecialchars($mesa['numero_mesa']) ?>.png" class="btn btn-small">
                                                    <i class="fas fa-download"></i> Descargar
                                                </a>
                                            <?php else: ?>
                                                <div class="no-image">Sin QR</div>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <div class="action-buttons">
                                                <a href="?editar=<?= $mesa['id_mesa'] ?>" class="btn btn-small btn-primary" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="?tab=listado_mesas" method="post" style="display: inline;" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta mesa?');">
                                                    <input type="hidden" name="action" value="eliminar_mesa">
                                                    <input type="hidden" name="id_mesa" value="<?= $mesa['id_mesa'] ?>">
                                                    <button type="submit" class="btn btn-small btn-danger" title="Eliminar">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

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
            <?php endif; ?>
        </div>
    </main>
</div>

<script>

//SOLO PARA NOTIFIACAIONES

document.addEventListener('DOMContentLoaded', function() {
        
        const alerts = document.querySelectorAll('.alert-success, .alert-danger');

        alerts.forEach(function(alert) {

            //TEMPORTIZADOR
            
            setTimeout(function() {
                
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';

                setTimeout(function() {
                    alert.remove();
                }, 500); 

            }, 5000); 
        });
    });
</script>

</body>
</html>