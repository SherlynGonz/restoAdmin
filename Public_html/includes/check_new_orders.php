<?php
//

session_start();
if (!isset($_SESSION['id_usuario'])) { exit(); }

include 'includes/conexion.php';



$sql = "SELECT id_pedido, id_mesa, nombre_cliente, ... FROM pedidos WHERE impreso = 0 AND estado_pedido != 'entregado'";
$result = $conexion->query($sql);

$orders = [];
while($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
echo json_encode($orders);
?>