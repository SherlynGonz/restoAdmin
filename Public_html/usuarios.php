<?php
require_once 'includes/class_usuario.php';

/* ===== SESIÓN ===== */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

/* ===== MODELO ===== */
$usuarioModel = new Usuario();

/* ===== MENSAJES ===== */
$mensaje_exito = '';
$mensaje_error = '';

/* ===== PROCESAR FORMULARIOS ===== */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'])) {

    /* ========= CREAR USUARIO ========= */
    if ($_POST['action'] === 'crear_usuario') {

        $nombre_completo  = trim($_POST['nombre_completo'] ?? '');
        $email_usuario    = trim($_POST['email_usuario'] ?? '');
        $password_usuario = $_POST['password_usuario'] ?? '';
        $rol_usuario      = trim($_POST['rol_usuario'] ?? 'usuario');

        if (empty($nombre_completo) || empty($email_usuario) || empty($password_usuario)) {
            $mensaje_error = "Todos los campos son obligatorios.";
        } else {
            $resultado = $usuarioModel->crear(
                $nombre_completo,
                $email_usuario,
                $password_usuario,
                $rol_usuario
            );

            if ($resultado === true) {
                $mensaje_exito = "Usuario creado exitosamente.";
            } else {
                $mensaje_error = $resultado;
            }
        }
    }

    /* ========= ELIMINAR USUARIO ========= */
    if ($_POST['action'] === 'eliminar_usuario') {
        $id_usuario = (int)($_POST['id_usuario'] ?? 0);

        if ($id_usuario > 0) {
            $stmt = $usuarioModel->db->prepare(
                "DELETE FROM usuarios WHERE id_usuario = ?"
            );
            $stmt->bind_param("i", $id_usuario);

            if ($stmt->execute()) {
                $mensaje_exito = "Usuario eliminado correctamente.";
            } else {
                $mensaje_error = "Error al eliminar el usuario.";
            }
            $stmt->close();
        }
    }
}

/* ===== TAB ACTIVA ===== */
$tab = $_GET['tab'] ?? 'crear_usuario';

/* ===== LISTADO DE USUARIOS ===== */
$usuarios_list = [];

if ($tab === 'ver_usuarios') {
    $sql = "SELECT id_usuario, nombre_completo, email_usuario, rol_usuario 
            FROM usuarios 
            ORDER BY fecha_creacion DESC";

    $resultado = $usuarioModel->db->query($sql);

    if ($resultado) {
        while ($fila = $resultado->fetch_assoc()) {
            $usuarios_list[] = $fila;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="./assets/css/admin_style.css">
</head>
<body>

<div class="dashboard-container">
<?php include 'includes/header_admins.php'; ?>

<main class="main-content">
    <h1>Gestión de Usuarios</h1>

    <?php if ($mensaje_exito): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensaje_exito) ?></div>
    <?php endif; ?>

    <?php if ($mensaje_error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($mensaje_error) ?></div>
    <?php endif; ?>

    <div class="tabs">
        <a class="tab <?= $tab === 'crear_usuario' ? 'active' : '' ?>" href="?tab=crear_usuario">Crear Usuario</a>
        <a class="tab <?= $tab === 'ver_usuarios' ? 'active' : '' ?>" href="?tab=ver_usuarios">Ver Usuarios</a>
    </div>

    <!-- CREAR USUARIO -->
    <?php if ($tab === 'crear_usuario'): ?>
    <form method="post">
        <input type="hidden" name="action" value="crear_usuario">

        <input type="text" name="nombre_completo" placeholder="Nombre completo" required>
        <input type="email" name="email_usuario" placeholder="Email" required>
        <input type="password" name="password_usuario" placeholder="Contraseña" required>

        <select name="rol_usuario">
            <option value="usuario">Usuario</option>
            <option value="admin">Administrador</option>
        </select>

        <button type="submit">Crear</button>
    </form>
    <?php endif; ?>

    <!-- LISTAR USUARIOS -->
    <?php if ($tab === 'ver_usuarios'): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($usuarios_list as $u): ?>
        <tr>
            <td><?= $u['id_usuario'] ?></td>
            <td><?= htmlspecialchars($u['nombre_completo']) ?></td>
            <td><?= htmlspecialchars($u['email_usuario']) ?></td>
            <td><?= $u['rol_usuario'] ?></td>
            <td>
                <form method="post" style="display:inline">
                    <input type="hidden" name="action" value="eliminar_usuario">
                    <input type="hidden" name="id_usuario" value="<?= $u['id_usuario'] ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>

</main>
</div>

</body>
</html>
