<?php
require_once 'includes/class_usuario.php';

$usuario = new Usuario();

echo "✅ Clase Usuario cargada correctamente<br>";

// PROBAR OBTENER USUARIO POR ID
$resultado = $usuario->obtenerPorId(1);

if ($resultado) {
    echo "Usuario encontrado:<br>";
    echo "ID: " . $resultado['id_usuario'] . "<br>";
    echo "Nombre: " . $resultado['nombre_completo'] . "<br>";
    echo "Rol: " . $resultado['rol_usuario'];
} else {
    echo "❌ No se encontró el usuario";
}
echo "<hr>Probando login:<br>";

$login = $usuario->login('correo@prueba.com', '1234');

if ($login) {
    echo "✅ Login correcto<br>";
    echo "Bienvenido: " . $login['nombre_completo'];
} else {
    echo "❌ Login incorrecto";
}
