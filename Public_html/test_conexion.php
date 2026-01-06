<?php
require_once 'includes/conexion.php';

$conexion = new Conexion();

if ($conexion->db) {
    echo "✅ Conexión OK";
} else {
    echo "❌ Error de conexión";
}
