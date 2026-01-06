<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}




if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit();
}


// Obtener el nombre de la página actual para marcar el enlace activo
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RestoAdmin - Dashboard</title>

    <link rel="icon" href="../assets/img/Imagen1.png" type="image/png">

    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-header">
        <a href="../dashboard.php" class="logo">
            <i class="fas fa-utensils"></i>
            <span>RestoAdmin</span>
        </a>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <li>
                <a href="../dashboard.php" class="<?= ($pagina_actual == 'dashboard.php') ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt fa-fw"></i> <span>Dashboard</span>
                </a>
            </li>

            
            <li>
                <a href="../usuarios.php" class="<?= ($pagina_actual == 'usuarios.php') ? 'active' : '' ?>">
                    <i class="fas fa-users fa-fw"></i> <span>Usuarios</span>
                </a>
            </li>
            


            
            <li>
                <a href="../mesas.php" class="<?= ($pagina_actual == 'mesas.php') ? 'active' : '' ?>">
                    <i class="fas fa-utensils fa-fw"></i>
                    <span>Mesas</span>
                </a>
            </li>


        </ul>
    </nav>
    <div class="sidebar-footer">
        <a href="logout.php"><i class="fas fa-sign-out-alt fa-fw"></i> <span>Cerrar Sesión</span></a>
    </div>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.querySelector('.sidebar');

        // Nos aseguramos que ambos elementos existan antes de añadir el evento
        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', () => {
                sidebar.classList.toggle('is-open');
            });
        }
    });
</script>
</body>
</html>